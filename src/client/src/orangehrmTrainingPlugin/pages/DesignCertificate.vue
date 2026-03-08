<template>
  <div class="orangehrm-background-container">
    <div class="orangehrm-paper-container">
      <div class="orangehrm-background-container">
        <div class="orangehrm-card-container">
          <h6 class="oxd-text oxd-text--h6 orangehrm-main-title">
            Certificate Designer: {{ courseTitle }}
          </h6>

          <div class="oxd-form-row">
            <div class="oxd-grid-2 orangehrm-full-width-grid">
              <div class="oxd-grid-item oxd-grid-item--gutters">
                <div class="oxd-input-group oxd-input-field-bottom-space">
                  <div class="oxd-input-group__label-wrapper">
                    <label class="oxd-label">Background Image URL</label>
                  </div>
                  <div class="oxd-input-group__control">
                    <input
                      v-model="bgImageUrl"
                      class="oxd-input oxd-input--active"
                      placeholder="e.g. /images/cert-bg.png"
                    />
                  </div>
                </div>
              </div>
              <div class="oxd-grid-item oxd-grid-item--gutters">
                <button
                  class="oxd-button oxd-button--medium oxd-button--secondary"
                  style="margin-top: 30px"
                  @click="onSave"
                >
                  Save Design
                </button>
                <button
                  class="oxd-button oxd-button--medium oxd-button--ghost orangehrm-left-space"
                  style="margin-top: 30px"
                  @click="onCancel"
                >
                  Cancel
                </button>
              </div>
            </div>
          </div>

          <div
            class="certificate-designer-layout"
            style="display: flex; gap: 20px; margin-top: 20px"
          >
            <!-- Draggable Tokens Sidebar -->
            <div
              class="tokens-sidebar"
              style="
                width: 250px;
                background: #f4f6f8;
                border: 1px solid #ddd;
                padding: 15px;
                border-radius: 4px;
              "
            >
              <h6 class="oxd-text oxd-text--h6" style="margin-bottom: 15px">
                Available Tokens
              </h6>
              <p
                class="oxd-text oxd-text--p"
                style="font-size: 12px; color: #64728c; margin-bottom: 15px"
              >
                Drag elements to the canvas to define where they should print on
                the certificate.
              </p>

              <div
                v-for="token in availableTokens"
                :key="token.id"
                class="token-item"
                draggable="true"
                style="
                  background: white;
                  border: 1px solid #ccc;
                  padding: 10px;
                  margin-bottom: 10px;
                  cursor: grab;
                  text-align: center;
                  border-radius: 4px;
                "
                @dragstart="onDragStart($event, token)"
              >
                {{ token.label }}
              </div>
            </div>

            <!-- Target Canvas Area -->
            <div
              class="canvas-area"
              style="
                flex: 1;
                border: 2px dashed #999;
                border-radius: 4px;
                min-height: 500px;
                position: relative;
                background-size: cover;
                background-position: center;
              "
              :style="{
                backgroundImage:
                  'url(' +
                  (bgImageUrl ||
                    '/webres_5acde3dbd43b49.02505593/themes/default/images/login/orangehrm-logo.png') +
                  ')',
              }"
              @drop="onDrop($event)"
              @dragover.prevent
              @dragenter.prevent
            >
              <div
                v-for="placedToken in placedTokens"
                :key="placedToken.id"
                :style="{
                  position: 'absolute',
                  left: placedToken.x + 'px',
                  top: placedToken.y + 'px',
                  fontSize: placedToken.fontSize + 'px',
                  color: placedToken.color,
                  background: 'rgba(255,255,255,0.8)',
                  padding: '4px',
                  border: '1px solid #ff7b00',
                  cursor: 'move',
                }"
                draggable="true"
                @dragstart="onTokenDragStart($event, placedToken)"
              >
                {{ placedToken.label }}

                <span
                  style="
                    color: red;
                    margin-left: 8px;
                    cursor: pointer;
                    font-size: 14px;
                    font-weight: bold;
                  "
                  @click="removeToken(placedToken.id)"
                  >×</span
                >
              </div>

              <div
                v-if="!bgImageUrl"
                style="
                  position: absolute;
                  top: 50%;
                  left: 50%;
                  transform: translate(-50%, -50%);
                  color: #666;
                  font-size: 18px;
                "
              >
                Canvas Area (Background missing)
              </div>
            </div>
          </div>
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
  name: 'DesignCertificate',
  setup() {
    // In a real scenario, this is fetched from router params; assuming Course ID 1 for now implementation.
    const courseId = ref(1);
    const courseTitle = ref('Course 1 Placeholder');

    const bgImageUrl = ref('');

    // Elements that CAN be dragged into the canvas
    const availableTokens = ref([
      {id: 'T1', tokenValue: '{EmployeeName}', label: 'Employee Name'},
      {id: 'T2', tokenValue: '{CourseName}', label: 'Course Name'},
      {id: 'T3', tokenValue: '{CompletionDate}', label: 'Completion Date'},
      {id: 'T4', tokenValue: '{CompanyLogo}', label: 'Company Logo'},
    ]);

    // Elements already placed on the canvas
    const placedTokens = ref<any[]>([]);

    let draggedTokenData: any = null;
    let draggedPlacedTokenId: string | null = null;
    let dragOffsetX = 0;
    let dragOffsetY = 0;

    const fetchConfig = async () => {
      try {
        const api = new APIService(
          '/api/v2',
          `/training/courses/${courseId.value}/certificate-template`,
        );
        const resp = await api.getAll();
        if (resp.data.data) {
          bgImageUrl.value = resp.data.data.backgroundImagePath || '';
          if (resp.data.data.layoutConfig) {
            try {
              placedTokens.value = JSON.parse(resp.data.data.layoutConfig);
            } catch (e) {
              console.error(
                'Invalid JSON in layout config',
                resp.data.data.layoutConfig,
              );
            }
          }
        }
      } catch (e) {
        console.error('Failed to load template layout', e);
      }
    };

    onMounted(() => {
      fetchConfig();
    });

    // Handle dragging from the Sidebar
    const onDragStart = (e: DragEvent, token: any) => {
      draggedTokenData = token;
      draggedPlacedTokenId = null; // It's coming from sidebar, not canvas
      if (e.dataTransfer) e.dataTransfer.dropEffect = 'copy';
    };

    // Handle dragging an ALREADY placed token inside the Canvas
    const onTokenDragStart = (e: DragEvent, placedToken: any) => {
      draggedTokenData = null;
      draggedPlacedTokenId = placedToken.id;

      // Calculate where the mouse is relative to the token's top-left corner
      const rect = (e.target as HTMLElement).getBoundingClientRect();
      dragOffsetX = e.clientX - rect.left;
      dragOffsetY = e.clientY - rect.top;

      if (e.dataTransfer) e.dataTransfer.dropEffect = 'move';
    };

    const onDrop = (e: DragEvent) => {
      e.preventDefault();

      // Calculate coordinates relative to the canvas container
      const canvasRect = (
        e.currentTarget as HTMLElement
      ).getBoundingClientRect();

      // If we dragged from the sidebar, create a new instance
      if (draggedTokenData) {
        placedTokens.value.push({
          id: `PT-${Date.now()}`,
          tokenValue: draggedTokenData.tokenValue,
          label: draggedTokenData.label,
          x: e.clientX - canvasRect.left - 50, // rough center offset
          y: e.clientY - canvasRect.top - 15,
          fontSize: 24, // default font size
          color: '#000000',
        });
        draggedTokenData = null;
      }
      // If we moved an existing token inside the canvas, update its position
      else if (draggedPlacedTokenId) {
        const token = placedTokens.value.find(
          (t) => t.id === draggedPlacedTokenId,
        );
        if (token) {
          token.x = e.clientX - canvasRect.left - dragOffsetX;
          token.y = e.clientY - canvasRect.top - dragOffsetY;
        }
        draggedPlacedTokenId = null;
      }
    };

    const removeToken = (id: string) => {
      placedTokens.value = placedTokens.value.filter((t) => t.id !== id);
    };

    const onSave = async () => {
      try {
        const payload = {
          backgroundImagePath: bgImageUrl.value,
          layoutConfig: placedTokens.value,
        };
        const api = new APIService(
          '/api/v2',
          `/training/courses/${courseId.value}/certificate-template`,
        );
        await api.create(payload);
        alert('Certificate Design Saved Successfully!');
      } catch (error) {
        console.error(error);
        alert('Failed to save certificate design.');
      }
    };

    const onCancel = () => {
      alert('Back to Course Catalog logic');
    };

    return {
      courseTitle,
      bgImageUrl,
      availableTokens,
      placedTokens,
      onDragStart,
      onTokenDragStart,
      onDrop,
      removeToken,
      onSave,
      onCancel,
    };
  },
});
</script>
