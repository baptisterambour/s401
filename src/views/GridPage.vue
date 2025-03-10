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

const layouts = {
  default: [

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