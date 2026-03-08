<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('My Skill Gaps') }}
            </h5>
          </div>
        </div>
        <div class="oxd-table-filter-area">
          <div class="oxd-form-row">
            <!-- Add future filters here -->
          </div>
        </div>
      </div>

      <div class="oxd-grid-3 orangehrm-dashboard-grid">
        <div
          v-for="gap in skillGaps"
          :key="gap.id"
          class="oxd-grid-item oxd-grid-item--gutters"
        >
          <div
            class="oxd-sheet oxd-sheet--rounded oxd-sheet--white orangehrm-dashboard-widget"
          >
            <div class="orangehrm-dashboard-widget-header">
              <div class="orangehrm-dashboard-widget-name">
                <h6 class="oxd-text oxd-text--h6">
                  Skill Name: {{ gap.skillName }}
                </h6>
              </div>
            </div>
            <div class="orangehrm-dashboard-widget-body">
              <p class="oxd-text oxd-text--p">
                Current Level: <strong>{{ gap.currentLevel }}</strong>
              </p>
              <p class="oxd-text oxd-text--p">
                Required Level: <strong>{{ gap.requiredLevel }}</strong>
              </p>
              <p class="oxd-text oxd-text--p">
                Gap Severity: <strong>High</strong>
              </p>
            </div>
          </div>
        </div>

        <div
          v-if="skillGaps.length === 0"
          class="oxd-grid-item oxd-grid-item--gutters"
          style="width: 100%"
        >
          <p class="oxd-text oxd-text--p" style="text-align: center">
            No Skill Gaps reported. You are perfectly aligned with your role
            requirements!
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
/* eslint-disable */
import {defineComponent, ref, onMounted} from 'vue';

export default defineComponent({
  name: 'MySkillGaps',
  setup() {
    const skillGaps = ref<any[]>([]);

    onMounted(() => {
      // Fetch skill gaps from /api/v2/career-development/...
    });

    return {
      skillGaps,
    };
  },
});
</script>
