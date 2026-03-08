<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="orangehrm-background-container">
        <div class="orangehrm-card-container">
          <h6 class="oxd-text oxd-text--h6 orangehrm-main-title">
            Survey Details
          </h6>

          <form class="oxd-form" @submit.prevent="onSubmit">
            <p class="oxd-text oxd-text--p">
              You are taking Survey ID: {{ surveyId }}
            </p>

            <!-- Future: Render dynamic questions here based on SurveyQuestion entities -->
            <div class="oxd-form-row">
              <div class="oxd-input-group oxd-input-field-bottom-space">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Example Question</label>
                </div>
                <div class="oxd-input-group__control">
                  <input
                    class="oxd-input oxd-input--active"
                    placeholder="Your Answer"
                  />
                </div>
              </div>
            </div>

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
                Submit Answers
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

export default defineComponent({
  name: 'TakeSurvey',
  setup() {
    // In a real implementation this would come from router parameters
    const surveyId = ref(1);

    const onSubmit = async () => {
      try {
        alert('Survey submitted successfully (API pending)!');
      } catch (e) {
        console.error(e);
      }
    };

    const onCancel = () => {
      alert('Cancel action');
    };

    return {
      surveyId,
      onSubmit,
      onCancel,
    };
  },
});
</script>
