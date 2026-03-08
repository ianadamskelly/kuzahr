<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="orangehrm-header-container">
        <oxd-text tag="h6" class="orangehrm-main-title">
          {{ $t('Training Courses') }}
        </oxd-text>
        <div>
          <oxd-button
            label="Add Course"
            icon-name="plus"
            display-type="secondary"
            @click="onAddCourse"
          />
        </div>
      </div>

      <div class="orangehrm-container">
        <div class="oxd-table" role="table">
          <div class="oxd-table-header" role="rowgroup">
            <div class="oxd-table-row" role="row">
              <div class="oxd-table-header-cell" role="columnheader">Title</div>
              <div class="oxd-table-header-cell" role="columnheader">
                Description
              </div>
              <div class="oxd-table-header-cell" role="columnheader">
                Actions
              </div>
            </div>
          </div>
          <div class="oxd-table-body" role="rowgroup">
            <div
              v-for="course in courses"
              :key="course.id"
              class="oxd-table-row oxd-table-row--with-border"
              role="row"
            >
              <div class="oxd-table-cell" role="cell">
                <div>{{ course.title }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div>{{ course.description }}</div>
              </div>
              <div class="oxd-table-cell" role="cell">
                <div class="oxd-table-cell-actions">
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    title="Edit Course"
                    @click="onEditCourse(course)"
                  >
                    <i class="oxd-icon bi-pencil-fill"></i>
                  </button>
                  <button
                    class="oxd-icon-button oxd-table-cell-action-space"
                    title="Design Certificate"
                    @click="onDesignCertificate(course.id)"
                  >
                    <i class="oxd-icon bi-image"></i>
                  </button>
                </div>
              </div>
            </div>
            <div v-if="courses.length === 0" class="oxd-table-row" role="row">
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
              {{ isEdit ? 'Edit Course' : 'Add Course' }}
            </h6>
          </div>
          <form class="oxd-form" @submit.prevent="saveCourse">
            <div class="oxd-form-row">
              <div class="oxd-input-group">
                <div class="oxd-input-group__label-wrapper">
                  <label class="oxd-label">Course Title *</label>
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
  name: 'CourseList',
  setup() {
    const courses = ref<any[]>([]);
    const isModalOpen = ref(false);
    const isEdit = ref(false);
    const saving = ref(false);

    const api = new APIService((window as any).appGlobal.baseUrl, '/api/v2/training/courses');

    const form = reactive({
      id: null,
      title: '',
      description: ''
    });

    const fetchCourses = async () => {
      try {
        const response = await api.getAll();
        courses.value = response.data.data; // KuzaHR generic rest controller nests results in data.data
      } catch (error) {
        console.error('Failed to fetch courses', error);
      }
    };

    onMounted(() => {
      fetchCourses();
    });

    const onAddCourse = () => {
      isEdit.value = false;
      form.id = null;
      form.title = '';
      form.description = '';
      isModalOpen.value = true;
    };

    const onEditCourse = (course: any) => {
      isEdit.value = true;
      form.id = course.id;
      form.title = course.title;
      form.description = course.description;
      isModalOpen.value = true;
    };

    const saveCourse = async () => {
      saving.value = true;
      try {
        if (isEdit.value && form.id !== null) {
          const editApi = new APIService((window as any).appGlobal.baseUrl, `/api/v2/training/courses`);
          await editApi.update(form.id, form);
        } else {
          await api.create(form);
        }
        isModalOpen.value = false;
        await fetchCourses();
      } catch (err) {
        console.error('Failed to save course', err);
        alert('Failed to save course.');
      } finally {
        saving.value = false;
      }
    };

    const onDesignCertificate = (id: number) => {
      // In future iteration, we will use Vue Router to navigate here.
      alert(`Routing to Certificate Designer for Course ${id}...`);
    };

    return {
      courses,
      isModalOpen,
      isEdit,
      saving,
      form,
      onAddCourse,
      onEditCourse,
      saveCourse,
      onDesignCertificate,
    };
  },
});
</script>
