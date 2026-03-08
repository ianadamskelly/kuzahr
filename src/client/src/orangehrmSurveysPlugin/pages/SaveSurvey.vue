<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="orangehrm-background-container">
        <div class="orangehrm-card-container">
          <h6 class="oxd-text oxd-text--h6 orangehrm-main-title">
            {{ isEdit ? 'Edit Survey' : 'Add Survey' }}
          </h6>
          <form class="oxd-form" @submit.prevent="onSave">
            <div class="oxd-form-row">
              <div class="oxd-grid-2 orangehrm-full-width-grid">
                <div class="oxd-grid-item oxd-grid-item--gutters">
                  <div class="oxd-input-group oxd-input-field-bottom-space">
                    <div class="oxd-input-group__label-wrapper">
                      <label class="oxd-label oxd-input-field-required"
                        >Survey Title</label
                      >
                    </div>
                    <div class="oxd-input-group__control">
                      <input
                        v-model="survey.title"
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
                        v-model="survey.description"
                        class="oxd-textarea oxd-textarea--active oxd-textarea--resize-vertical"
                      ></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Question Builder Area (Future Iteration) -->
            <div class="oxd-divider"></div>
            <h6 class="oxd-text oxd-text--h6">Questions</h6>
            <div
              v-for="(question, index) in survey.questions"
              :key="index"
              class="oxd-form-row"
            >
              <div class="oxd-grid-2 orangehrm-full-width-grid">
                <div class="oxd-grid-item oxd-grid-item--gutters">
                  <div class="oxd-input-group oxd-input-field-bottom-space">
                    <div class="oxd-input-group__control">
                      <input
                        v-model="question.text"
                        class="oxd-input oxd-input--active"
                        placeholder="Question Text"
                      />
                    </div>
                  </div>
                </div>
                <!-- Controls to remove question -->
              </div>
            </div>

            <div class="oxd-form-row">
              <button
                type="button"
                class="oxd-button oxd-button--medium oxd-button--text"
                @click="addQuestion"
              >
                <i class="oxd-icon bi-plus oxd-button-icon"></i> Add Question
              </button>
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

export default defineComponent({
  name: 'SaveSurvey',
  setup() {
    const isEdit = ref(false);
    const survey = ref({
      id: null,
      title: '',
      description: '',
      questions: [{text: ''}],
    });

    const addQuestion = () => {
      survey.value.questions.push({text: ''});
    };

    const onSave = async () => {
      try {
        alert('Saved successfully (API integration pending)!');
      } catch (e) {
        console.error(e);
      }
    };

    const onCancel = () => {
      alert('Cancel action');
    };

    return {
      isEdit,
      survey,
      addQuestion,
      onSave,
      onCancel,
    };
  },
});
</script>
