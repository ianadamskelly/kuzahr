<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="oxd-table-filter">
        <div class="oxd-table-filter-header">
          <div class="oxd-table-filter-header-title">
            <h5 class="oxd-text oxd-text--h5 oxd-table-filter-title">
              {{ $t('My Assigned Training') }}
            </h5>
          </div>
        </div>
      </div>

      <!-- Future: Display actual sessions the user is enrolled in -->
      <div class="oxd-grid-3 orangehrm-dashboard-grid">
        <div
          v-for="record in assignedRecords"
          :key="record.id"
          class="oxd-grid-item oxd-grid-item--gutters"
        >
          <div
            class="oxd-sheet oxd-sheet--rounded oxd-sheet--white orangehrm-dashboard-widget"
          >
            <div class="orangehrm-dashboard-widget-header">
              <div class="orangehrm-dashboard-widget-name">
                <h6 class="oxd-text oxd-text--h6">Course Name Here</h6>
                <p class="oxd-text oxd-text--p">Session Date: 2026-04-01</p>
              </div>
            </div>
            <div class="orangehrm-dashboard-widget-body">
              <p class="oxd-text oxd-text--p">
                Status: <strong>{{ record.status }}</strong>
              </p>
              <br />
              <button
                class="oxd-button oxd-button--medium oxd-button--secondary"
                @click="onUploadCertificate(record.id)"
              >
                Upload PDF Certificate
              </button>
            </div>
          </div>
        </div>

        <div
          v-if="assignedRecords.length === 0"
          class="oxd-grid-item oxd-grid-item--gutters"
          style="width: 100%"
        >
          <p class="oxd-text oxd-text--p" style="text-align: center">
            No assigned training.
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
  name: 'MyAssignedCourses',
  setup() {
    const assignedRecords = ref<any[]>([]);

    const fetchMyTraining = async () => {
      try {
        const api = new APIService('/api/v2', '/training/employee/me/courses');
        const response = await api.getAll();
        assignedRecords.value = response.data.data;
      } catch (error) {
        console.error('Failed to fetch assigned training:', error);
      }
    };

    onMounted(() => {
      fetchMyTraining();
    });

    const onUploadCertificate = (recordId: number) => {
      alert('Upload Certificate modal coming in Iteration 2.');
    };

    return {
      assignedRecords,
      onUploadCertificate,
    };
  },
});
</script>
