<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('Survey Results') }}
            </h5>
          </div>
        </div>
      </div>

      <div class="orangehrm-background-container">
        <div class="orangehrm-card-container">
          <p class="oxd-text oxd-text--p">
            Displaying results for Survey ID: {{ surveyId }}
          </p>
          <!-- In future, render charts or table of responses per question -->
          <p class="oxd-text oxd-text--span">Coming soon.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
/* eslint-disable */
import {defineComponent, ref} from 'vue';

export default defineComponent({
  name: 'SurveyResults',
  setup() {
    // In a real implementation this would come from router parameters
    const surveyId = ref(1);

    return {
      surveyId,
    };
  },
});
</script>
