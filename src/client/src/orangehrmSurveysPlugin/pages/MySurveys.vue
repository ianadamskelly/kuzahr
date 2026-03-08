<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('My Surveys') }}
            </h5>
          </div>
        </div>
      </div>

      <div class="oxd-grid-3 orangehrm-dashboard-grid">
        <div
          v-for="survey in activeSurveys"
          :key="survey.id"
          class="oxd-grid-item oxd-grid-item--gutters"
        >
          <div
            class="oxd-sheet oxd-sheet--rounded oxd-sheet--white orangehrm-dashboard-widget"
          >
            <div class="orangehrm-dashboard-widget-header">
              <div class="orangehrm-dashboard-widget-name">
                <h6 class="oxd-text oxd-text--h6">{{ survey.title }}</h6>
              </div>
            </div>
            <div class="orangehrm-dashboard-widget-body">
              <p class="oxd-text oxd-text--p">{{ survey.description }}</p>
              <br />
              <button
                class="oxd-button oxd-button--medium oxd-button--secondary"
                @click="onTakeSurvey(survey.id)"
              >
                Take Survey
              </button>
            </div>
          </div>
        </div>

        <div
          v-if="activeSurveys.length === 0"
          class="oxd-grid-item oxd-grid-item--gutters"
          style="width: 100%"
        >
          <p class="oxd-text oxd-text--p" style="text-align: center">
            No active surveys available at this time.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
/* eslint-disable */
import {defineComponent, ref, onMounted} from 'vue';
import {APIService} from '@/core/util/services/api.service';

export default defineComponent({
  name: 'MySurveys',
  setup() {
    const activeSurveys = ref<any[]>([]);

    const fetchActiveSurveys = async () => {
      try {
        const api = new APIService('/api/v2', '/surveys/my-surveys');
        const response = await api.getAll();
        activeSurveys.value = response.data.data.filter((s: any) => s.isActive);
      } catch (error) {
        console.error('Failed to fetch surveys', error);
      }
    };

    onMounted(() => {
      fetchActiveSurveys();
    });

    const onTakeSurvey = (id: number) => {
      // Future routing: router.push(`/surveys/take/${id}`)
      alert(`Take Survey ${id} functionality coming soon.`);
    };

    return {
      activeSurveys,
      onTakeSurvey,
    };
  },
});
</script>
