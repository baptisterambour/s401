<template>
  <div class="container">
    <main class="grid">
      <component
        v-for="(item,index) in currentLayout"
        :is="item.type"
        :key="index"
        v-bind="item"
        @click="handleClick(item.content)"
      />
    </main>
  </div>
</template>

<script setup lang="ts">

import { ref } from 'vue';
import GridItem from "@/components/GridItem.vue";
import FormComponent from "@/components/FormComponent.vue";

const layouts = {
  default: [
    { type: GridItem, width: 3, height: 1, index: 1, content: 'A' },
    { type: GridItem, width: 2, height: 2, index: 7, content: 'B' },
    { type: GridItem, width: 1, height: 1, index: 18, content: 'C' },
    { type: GridItem, width: 3, height: 1, index: 15, content: 'D' },
    { type: GridItem, width: 1, height: 1, index: 9, content: 'E' },
    { type: FormComponent, width: 3, height: 2, index: 10},
  ],
  expandedA: [
    { type: GridItem, width: 6, height: 2, index: 1, content: 'A' },
    { type: GridItem, width: 2, height: 2, index: 13, content: 'B' },
    { type: GridItem, width: 1, height: 1, index: 17, content: 'C' },
    { type: GridItem, width: 3, height: 1, index: 21, content: 'D' },
    { type: GridItem, width: 1, height: 1, index: 23, content: 'E' },
    { type: FormComponent, width: 3, height: 2, index: 25 },
  ],
};

const handleClick = (content: string) => {
  if (content === 'A') {
    currentLayout.value = layouts.expandedA;
  } else {
    currentLayout.value = layouts.default;
  }
};

const currentLayout = ref(layouts.default);

</script>

<style scoped>
.container {
  display: flex;
  flex-direction: column;
  height: 100vh;
}
.header {
  background: #333;
  color: white;
  text-align: center;
  padding: 10px;
}
.grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  grid-template-rows: repeat(4, 1fr);
  gap: 10px;
  padding: 20px;
  flex-grow: 1;
}
</style>