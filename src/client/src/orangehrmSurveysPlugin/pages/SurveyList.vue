<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('Surveys') }}
            </h5>
          </div>
        </div>
        <div class="oxd-table-filter-area">
          <div class="oxd-form-row">
            <button
              class="oxd-button oxd-button--medium oxd-button--secondary"
              style="margin-left: auto; float: right"
              @click="onAddSurvey"
            >
              <i class="oxd-icon bi-plus oxd-button-icon"></i> Add Survey
            </button>
          </div>
        </div>
      </div>

      <div class="oxd-table-container">
        <div class="oxd-table" role="table">
          <div class="oxd-table-header" role="rowgroup">
            <div class="oxd-table-row" role="row">
              <div class="oxd-table-header-cell" role="columnheader">Title</div>
              <div class="oxd-table-header-cell" role="columnheader">
                Description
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
              v-for="survey in surveys"
              :key="survey.id"
              class="oxd-table-row oxd-table-row--with-border"
              role="row"
            >
              <div class="oxd-table-cell" role="cell">
                <div>{{ survey.title }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ survey.description }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ survey.isActive ? 'Active' : 'Inactive' }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div class="oxd-table-cell-actions">
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    @click="onEditSurvey(survey)"
                  >
                    <i class="oxd-icon bi-pencil-fill"></i>
                  </button>
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    title="View Results"
                    @click="onViewResults(survey.id)"
                  >
                    <i class="oxd-icon bi-bar-chart-fill"></i>
                  </button>
                </div>
              </div>
            </div>
            <div v-if="surveys.length === 0" class="oxd-table-row" role="row">
              <div
                class="oxd-table-cell oxd-padding-cell"
                style="text-align: center; width: 100%; flex: 1"
                role="cell"
              >
                <div class="oxd-text oxd-text--span">No Records Found</div>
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
              {{ isEdit ? 'Edit Survey' : 'Add Survey' }}
            </h6>
          </div>
          <form class="oxd-form" @submit.prevent="saveSurvey">
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Survey Title *</label>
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
                  <label class="oxd-label">Active Status</label>
                </div>
                <div class="oxd-input-group__control">
                  <input v-model="form.isActive" type="checkbox" /> Is Active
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
  name: 'SurveyList',
  setup() {
    const surveys = ref<any[]>([]);
    const isModalOpen = ref(false);
    const isEdit = ref(false);
    const saving = ref(false);

    const api = new APIService((window as any).appGlobal.baseUrl, '/api/v2/surveys');

    const form = reactive({
      id: null,
      title: '',
      description: '',
      isActive: true
    });

    const fetchSurveys = async () => {
      try {
        const response = await api.getAll();
        surveys.value = response.data.data;
      } catch (error) {
        console.error('Failed to fetch surveys', error);
      }
    };

    onMounted(() => {
      fetchSurveys();
    });

    const onAddSurvey = () => {
      isEdit.value = false;
      form.id = null;
      form.title = '';
      form.description = '';
      form.isActive = true;
      isModalOpen.value = true;
    };

    const onEditSurvey = (survey: any) => {
      isEdit.value = true;
      form.id = survey.id;
      form.title = survey.title;
      form.description = survey.description;
      form.isActive = survey.isActive;
      isModalOpen.value = true;
    };

    const saveSurvey = async () => {
      saving.value = true;
      try {
        if (isEdit.value && form.id !== null) {
          const editApi = new APIService((window as any).appGlobal.baseUrl, `/api/v2/surveys`);
          await editApi.update(form.id, form);
        } else {
          await api.create(form);
        }
        isModalOpen.value = false;
        await fetchSurveys();
      } catch (err) {
        console.error('Failed to save survey', err);
        alert('Failed to save survey. Check console.');
      } finally {
        saving.value = false;
      }
    };

    const onViewResults = (id: number) => {
      alert(`View Results for Survey ${id} coming soon.`);
    };

    return {
      surveys,
      isModalOpen,
      isEdit,
      saving,
      form,
      onAddSurvey,
      onEditSurvey,
      saveSurvey,
      onViewResults,
    };
  },
});
</script>
