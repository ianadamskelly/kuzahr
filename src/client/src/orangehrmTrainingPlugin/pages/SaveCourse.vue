<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="orangehrm-background-container">
        <div class="orangehrm-card-container">
          <h6 class="oxd-text oxd-text--h6 orangehrm-main-title">
            {{ isEdit ? 'Edit Course' : 'Add Course' }}
          </h6>
          <form class="oxd-form" @submit.prevent="onSave">
            <div class="oxd-form-row">
              <div class="oxd-grid-2 orangehrm-full-width-grid">
                <div class="oxd-grid-item oxd-grid-item--gutters">
                  <div class="oxd-input-group oxd-input-field-bottom-space">
                    <div class="oxd-input-group__label-wrapper">
                      <label class="oxd-label oxd-input-field-required"
                        >Course Title</label
                      >
                    </div>
                    <div class="oxd-input-group__control">
                      <input
                        v-model="course.title"
                        class="oxd-input oxd-input--active"
                        required
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="oxd-form-row">
              <div class="oxd-grid-1 orangehrm-full-width-grid">
                <div class="oxd-grid-item oxd-grid-item--gutters">
                  <div class="oxd-input-group oxd-input-field-bottom-space">
                    <div class="oxd-input-group__label-wrapper">
                      <label class="oxd-label">Description</label>
                    </div>
                    <div class="oxd-input-group__control">
                      <textarea
                        v-model="course.description"
                        class="oxd-textarea oxd-textarea--active oxd-textarea--resize-vertical"
                      ></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Future: Add Course material sections & Certificate design buttons here -->

            <div class="oxd-form-actions">
              <button
                type="button"
                class="oxd-button oxd-button--medium oxd-button--ghost"
                @click="onCancel"
              >
                Cancel
              </button>
              <button
                type="submit"
                class="oxd-button oxd-button--medium oxd-button--secondary orangehrm-left-space"
              >
                Save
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
import {defineComponent, ref} from 'vue';
import {APIService} from '@/core/util/services/api.service';

export default defineComponent({
  name: 'SaveCourse',
  setup() {
    const isEdit = ref(false); // In a real app this would read from router params
    const course = ref({
      id: null,
      title: '',
      description: '',
    });

    const onSave = async () => {
      try {
        const api = new APIService('/api/v2', '/training/courses');
        if (isEdit.value) {
          // await api.update(course.value.id, course.value);
        } else {
          // await api.create(course.value);
        }
        alert('Saved successfully (API integration pending)!');
      } catch (e) {
        console.error(e);
      }
    };

    const onCancel = () => {
      // window.history.back() or router.push
      alert('Cancel action');
    };

    return {
      isEdit,
      course,
      onSave,
      onCancel,
    };
  },
});
</script>
