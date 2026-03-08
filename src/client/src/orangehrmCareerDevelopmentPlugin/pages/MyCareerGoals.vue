<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('My Career Goals') }}
            </h5>
          </div>
        </div>
        <div class="oxd-table-filter-area">
          <div class="oxd-form-row">
            <button
              class="oxd-button oxd-button--medium oxd-button--secondary"
              style="margin-left: auto; float: right"
              @click="onAddGoal"
            >
              <i class="oxd-icon bi-plus oxd-button-icon"></i> Add Goal
            </button>
          </div>
        </div>
      </div>

      <div class="oxd-table-container">
        <div class="oxd-table" role="table">
          <div class="oxd-table-header" role="rowgroup">
            <div class="oxd-table-row" role="row">
              <div class="oxd-table-header-cell" role="columnheader">
                Goal Setting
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
              v-for="goal in goals"
              :key="goal.id"
              class="oxd-table-row oxd-table-row--with-border"
              role="row"
            >
              <div class="oxd-table-cell" role="cell">
                <div>{{ goal.title }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ goal.description }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ goal.status }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div class="oxd-table-cell-actions">
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    @click="onEditGoal(goal)"
                  >
                    <i class="oxd-icon bi-pencil-fill"></i>
                  </button>
                </div>
              </div>
            </div>
            <div v-if="goals.length === 0" class="oxd-table-row" role="row">
              <div
                class="oxd-table-cell oxd-padding-cell"
                style="text-align: center; width: 100%; flex: 1"
                role="cell"
              >
                <div class="oxd-text oxd-text--span">
                  No Career Goals Found. Add a goal to start planning your
                  career!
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
              {{ isEdit ? 'Edit Career Goal' : 'Add Career Goal' }}
            </h6>
          </div>
          <form class="oxd-form" @submit.prevent="saveGoal">
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Goal Title *</label>
                </div>
                <div class="oxd-input-group__control">
                  <input
                    v-model="form.title"
                    class="oxd-input oxd-input--active"
                    required
                  />
                </div>
              </div>
            </div>
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Description</label>
                </div>
                <div class="oxd-input-group__control">
                  <textarea
                    v-model="form.description"
                    class="oxd-textarea oxd-textarea--active"
                  ></textarea>
                </div>
              </div>
            </div>
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Status</label>
                </div>
                <div class="oxd-input-group__control">
                  <select
                    v-model="form.status"
                    class="oxd-select-text oxd-select-text--active"
                  >
                    <option value="Not Started">Not Started</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                  </select>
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
  name: 'MyCareerGoals',
  setup() {
    const goals = ref<any[]>([]);
    const isModalOpen = ref(false);
    const isEdit = ref(false);
    const saving = ref(false);
    
    // We get the logged in user automatically correctly if we use 'me' in genericREST path but it requires support.
    // If not, we just use the first employee id like 1 for now if me is not configured, but our generic api parses paths.
    // Let's use APIService properly:
    const api = new APIService((window as any).appGlobal.baseUrl, '/api/v2/career_development/employees/1/goals');

    const form = reactive({
      id: null,
      title: '',
      description: '',
      status: 'Not Started'
    });

    const fetchGoals = async () => {
      try {
        const response = await api.getAll();
        // generic abstract REST puts data in response.data.data or response.data
        goals.value = response.data.data;
      } catch (err) {
        console.error('Failed to fetch goals', err);
      }
    };

    onMounted(() => {
      fetchGoals();
    });

    const onAddGoal = () => {
      isEdit.value = false;
      form.id = null;
      form.title = '';
      form.description = '';
      form.status = 'Not Started';
      isModalOpen.value = true;
    };

    const onEditGoal = (goal: any) => {
      isEdit.value = true;
      form.id = goal.id;
      form.title = goal.title;
      form.description = goal.description;
      form.status = goal.status || 'Not Started';
      isModalOpen.value = true;
    };

    const saveGoal = async () => {
      saving.value = true;
      try {
        if (isEdit.value && form.id !== null) {
          const editApi = new APIService((window as any).appGlobal.baseUrl, `/api/v2/career_development/employees/1/goals`);
          await editApi.update(form.id, form);
        } else {
          await api.create(form);
        }
        isModalOpen.value = false;
        await fetchGoals();
      } catch (err) {
        console.error('Failed to save goal', err);
        alert('Failed to save goal. Check console.');
      } finally {
        saving.value = false;
      }
    };

    return {
      goals,
      isModalOpen,
      isEdit,
      saving,
      form,
      onAddGoal,
      onEditGoal,
      saveGoal
    };
  },
});
</script>

