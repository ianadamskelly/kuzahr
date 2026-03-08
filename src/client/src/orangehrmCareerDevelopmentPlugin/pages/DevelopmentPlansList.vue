<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('Employee Development Plans') }}
            </h5>
          </div>
        </div>
        <div class="oxd-table-filter-area">
          <div class="oxd-form-row">
            <!-- Add future filters (e.g. filter by employee name) here -->
          </div>
        </div>
      </div>

      <div class="oxd-table-container">
        <table class="oxd-table">
          <thead class="oxd-table-header">
            <tr class="oxd-table-row">
              <th class="oxd-table-header-cell">Employee Name</th>
              <th class="oxd-table-header-cell">Area of Development</th>
              <th class="oxd-table-header-cell">Status</th>
              <th class="oxd-table-header-cell">Actions</th>
            </tr>
          </thead>
          <tbody class="oxd-table-body">
            <tr
              v-for="plan in plans"
              :key="plan.id"
              class="oxd-table-row oxd-table-row--with-border"
            >
              <td class="oxd-table-cell">{{ plan.employeeName }}</td>
              <td class="oxd-table-cell">{{ plan.areaOfDevelopment }}</td>
              <td class="oxd-table-cell">{{ plan.status }}</td>
              <td class="oxd-table-cell">
                <div class="oxd-table-cell-actions">
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    @click="onViewPlan(plan.id)"
                  >
                    <i class="oxd-icon bi-eye-fill"></i>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="plans.length === 0" class="oxd-table-row">
              <td
                colspan="4"
                class="oxd-table-cell oxd-padding-cell"
                style="text-align: center"
              >
                <span class="oxd-text oxd-text--span"
                  >No active development plans found across the team.</span
                >
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
/* eslint-disable */
import {defineComponent, ref, onMounted} from 'vue';

export default defineComponent({
  name: 'DevelopmentPlansList',
  setup() {
    const plans = ref<any[]>([]);

    onMounted(() => {
      // Fetch plans in future iteration
    });

    const onViewPlan = (id: number) => {
      alert(`View Development Plan ${id} coming in future iteration.`);
    };

    return {
      plans,
      onViewPlan,
    };
  },
});
</script>
