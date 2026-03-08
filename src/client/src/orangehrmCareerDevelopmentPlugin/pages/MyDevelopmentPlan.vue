<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('My Development Plan') }}
            </h5>
          </div>
        </div>
        <div class="oxd-table-filter-area">
          <div class="oxd-form-row">
            <button
              class="oxd-button oxd-button--medium oxd-button--secondary"
              style="margin-left: auto; float: right"
              @click="onAddPlan"
            >
              <i class="oxd-icon bi-plus oxd-button-icon"></i> Add Development
              Plan
            </button>
          </div>
        </div>
      </div>

      <div class="oxd-table-container">
        <div class="oxd-table" role="table">
          <div class="oxd-table-header" role="rowgroup">
            <div class="oxd-table-row" role="row">
              <div class="oxd-table-header-cell" role="columnheader">
                Area of Development
              </div>
              <div class="oxd-table-header-cell" role="columnheader">
                Action Plan
              </div>
              <div class="oxd-table-header-cell" role="columnheader">
                Target Date
              </div>
              <div class="oxd-table-header-cell" role="columnheader">
                Status
              </div>
              <div class="oxd-table-header-cell" role="columnheader">
                Actions
              </div>
            </div>
          </div>
          <div class="oxd-table-body" role="rowgroup">
            <div
              v-for="plan in plans"
              :key="plan.id"
              class="oxd-table-row oxd-table-row--with-border"
              role="row"
            >
              <div class="oxd-table-cell" role="cell">
                <div>{{ plan.areaOfDevelopment }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ plan.actionPlan }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ plan.targetDate }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ plan.status }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div class="oxd-table-cell-actions">
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    @click="onEditPlan(plan)"
                  >
                    <i class="oxd-icon bi-pencil-fill"></i>
                  </button>
                </div>
              </div>
            </div>
            <div v-if="plans.length === 0" class="oxd-table-row" role="row">
              <div
                class="oxd-table-cell oxd-padding-cell"
                style="text-align: center; width: 100%; flex: 1"
                role="cell"
              >
                <div class="oxd-text oxd-text--span">
                  No Development Plans Found. Start adding activities.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div
      v-if="isModalOpen"
      class="oxd-dialog-container-default"
      @click.self="isModalOpen = false"
    >
      <div
        class="oxd-dialog-container-default--inner"
        style="width: 500px; max-width: 90%"
      >
        <div
          class="oxd-sheet oxd-sheet--rounded oxd-sheet--white oxd-dialog-sheet oxd-dialog-sheet--shadow oxd-dialog-sheet--gutters"
        >
          <div class="orangehrm-modal-header">
            <h6 class="oxd-text oxd-text--h6">
              {{ isEdit ? 'Edit Development Plan' : 'Add Development Plan' }}
            </h6>
          </div>
          <form class="oxd-form" @submit.prevent="savePlan">
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Area of Development (Goal) *</label>
                </div>
                <div class="oxd-input-group__control">
                  <select
                    v-model="form.goalId"
                    class="oxd-select-text oxd-select-text--active"
                    required
                    :disabled="isEdit"
                  >
                    <option value="" disabled>Select Goal</option>
                    <option
                      v-for="goal in goals"
                      :key="goal.id"
                      :value="goal.id"
                    >
                      {{ goal.title }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Action Plan *</label>
                </div>
                <div class="oxd-input-group__control">
                  <textarea
                    v-model="form.actionPlan"
                    class="oxd-textarea oxd-textarea--active"
                    required
                  ></textarea>
                </div>
              </div>
            </div>
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Target Date</label>
                </div>
                <div class="oxd-input-group__control">
                  <input
                    v-model="form.targetDate"
                    type="date"
                    class="oxd-input oxd-input--active"
                  />
                </div>
              </div>
            </div>
            <div class="orangehrm-modal-footer">
              <button
                type="button"
                class="oxd-button oxd-button--medium oxd-button--ghost"
                @click="isModalOpen = false"
              >
                Cancel
              </button>
              <button
                type="submit"
                class="oxd-button oxd-button--medium oxd-button--secondary"
                style="margin-left: 10px"
                :disabled="saving"
              >
                {{ saving ? 'Saving...' : 'Save' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
/* eslint-disable */
import {defineComponent, ref, onMounted, reactive} from 'vue';
import {APIService} from '@/core/util/services/api.service';

export default defineComponent({
  name: 'MyDevelopmentPlan',
  setup() {
    const plans = ref<any[]>([]);
    const goals = ref<any[]>([]);
    const isModalOpen = ref(false);
    const isEdit = ref(false);
    const saving = ref(false);

    const apiPlans = new APIService((window as any).appGlobal.baseUrl, '/api/v2/career_development/employees/1/development-plans');
    const apiGoals = new APIService((window as any).appGlobal.baseUrl, '/api/v2/career_development/employees/1/goals');

    const form = reactive({
      id: null,
      goalId: '',
      actionPlan: '',
      targetDate: ''
    });

    const fetchData = async () => {
      try {
        const [plansData, goalsData] = await Promise.all([
          apiPlans.getAll(),
          apiGoals.getAll()
        ]);
        plans.value = plansData.data.data;
        goals.value = goalsData.data.data;
      } catch (err) {
        console.error('Failed to fetch data', err);
      }
    };

    onMounted(() => {
      fetchData();
    });

    const onAddPlan = () => {
      isEdit.value = false;
      form.id = null;
      form.goalId = '';
      form.actionPlan = '';
      form.targetDate = '';
      isModalOpen.value = true;
    };

    const onEditPlan = (plan: any) => {
      isEdit.value = true;
      form.id = plan.id;
      form.goalId = plan.goalId;
      form.actionPlan = plan.actionPlan;
      form.targetDate = plan.targetDate || '';
      isModalOpen.value = true;
    };

    const savePlan = async () => {
      if (!form.goalId) return;
      saving.value = true;
      try {
        if (isEdit.value && form.id !== null) {
          const editApi = new APIService((window as any).appGlobal.baseUrl, `/api/v2/career_development/development-plans`);
          await editApi.update(form.id, form);
        } else {
          const createApi = new APIService((window as any).appGlobal.baseUrl, `/api/v2/career_development/goals/${form.goalId}/development-plans`);
          await createApi.create(form);
        }
        isModalOpen.value = false;
        await fetchData();
      } catch (err) {
        console.error('Failed to save plan', err);
        alert('Failed to save plan.');
      } finally {
        saving.value = false;
      }
    };

    return {
      plans,
      goals,
      isModalOpen,
      isEdit,
      saving,
      form,
      onAddPlan,
      onEditPlan,
      savePlan
    };
  },
});
</script>
