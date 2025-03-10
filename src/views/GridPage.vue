<template>
  <div class="container">
    <main class="grid">
      <component
        v-for="(item,index) in currentLayout"
        :is="item.type"
        :key="index"
        v-bind="item"
      />
    </main>
  </div>
</template>

<script setup lang="ts">

import { ref } from 'vue';
import GridItem from '@/components/GridItem.vue';

const layouts = {
  default: [
    { type: GridItem, width: 3, height: 1, index: 1, content: 'A' },
    { type: GridItem, width: 2, height: 2, index: 7, content: 'B' },
    { type: GridItem, width: 1, height: 1, index: 18, content: 'C' },
    { type: GridItem, width: 3, height: 1, index: 15, content: 'D' },
    { type: GridItem, width: 1, height: 1, index: 9, content: 'E' },
  ]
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