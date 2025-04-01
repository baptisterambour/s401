<script lang="ts">
import {defineComponent, onMounted, ref} from 'vue';


export default defineComponent({
  props: {
    type: { // types can be Calendar, Task, Documents
      type: String,
      required: true
    }
  },
  setup(props) {
    const widgetType = ref(props.type);
    const widget = ref(getWidget(props.type));


    return {widgetType, widget};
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

onMounted(() => {
});

</script>

<template>

  <div class="header-widget">
    <div class="header-widget__header">
      <h2 class="header-widget__title">{{ widget.title }}</h2>
      <h3 class="header-widget__location">{{ widget.location }}</h3>
    </div>
    <div class="header-widget__content">
      <p class="header-widget__description">{{ widget.description }}</p>
    </div>
  </div>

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