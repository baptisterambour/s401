<script lang="ts">
import {defineComponent, nextTick, onMounted, ref} from 'vue';
import BasePopUp from "@/components/header-widget/BasePopUp.vue";


export default defineComponent({
  components: {BasePopUp},
  props: {
    type: { // types can be Calendar, Task, Documents
      type: String,
      required: true
    }
  },
  setup(props) {
    const widgetType = ref(props.type);
    const widget = ref(getWidget(props.type));
    const widgetRef = ref<HTMLElement | null>(null);
    const popupRef = ref<InstanceType<typeof BasePopUp> | null>(null);
    const popupPosition = ref({ top: "0px", left: "0px" });
    const popupVisible = ref("block");

    // Fonction pour calculer la position du popup
    const updatePopupPosition = () => {
      if (widgetRef.value && popupRef.value) {
        const widgetRect = widgetRef.value.getBoundingClientRect();
        // const popupRect = popupRef.value.$el.getBoundingClientRect();

        popupPosition.value = {
          top: `${widgetRect.bottom + window.scrollY}px`, // En dessous du widget
          left: `${widgetRect.left}px` // Aligné à droite
        };
        if (popupVisible.value === "none") {
          popupVisible.value = "block";
        } else {
          popupVisible.value = "none";
        }
      }
    };

    onMounted(() => {
      nextTick(updatePopupPosition);
      window.addEventListener("resize", updatePopupPosition);
      window.addEventListener("scroll", updatePopupPosition);
    });

    return { widgetType, widget, widgetRef, popupRef, popupPosition, popupVisible, updatePopupPosition };
  }

});

const getWidget = (widgetType: string) => {

  let title = '';
  let location = '';
  let description = '';

  switch (widgetType) {
    case 'Documents':
      title = '32/03/25';
      location = 'PDF';
      description = "Promotions d'hiver";
      break;
    case 'Calendar':
      title = '11:00';
      location = 'Salle de réunion';
      description = "Réunion quotidienne";
      break;
    case 'Task':
      title = '31/03/25';
      location = 'urgent';
      description = "Faire la compta";
      break;
    default:
      title = 'Unknown Widget';
      location = 'Unknown Location';
  }

  // Return the widget title and location
  return { title: title, location: location, description: description };
}

</script>

<template>

  <div ref="widgetRef" class="header-widget" @click="updatePopupPosition">

    <div class="header-widget__header">
      <h2 class="header-widget__title">{{ widget.title }}</h2>
      <h3 class="header-widget__location">{{ widget.location }}</h3>
    </div>
    <div class="header-widget__content">
      <p class="header-widget__description">{{ widget.description }}</p>
    </div>
  </div>

  <BasePopUp
      v-if="popupVisible"
      ref="popupRef"
      :title="widgetType"
      :style="{ top: popupPosition.top, left: popupPosition.left, display: popupVisible }" />

</template>

<style scoped>
.header-widget {
  display: flex;
  border: var(--base-900) 1px solid;
  background-color: var(--base-200);
  gap: 0;
  flex-direction: column;
  border-radius: 10px;
  padding: 5px 10px;
}

.header-widget * {
  font-size: 12px;
  margin: 0;
}

.header-widget > div {
  height: 20px;
}

.header-widget__header {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 5px;
}

.header-widget__content {
  display: flex;
  align-items: start;
  flex-direction: row;
}

h3 {
  margin: 0;
  font-weight: normal;
  border-left: var(--base-900) 1px solid;
  padding-left: 5px;
}

</style>