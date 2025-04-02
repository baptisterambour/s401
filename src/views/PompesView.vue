<template>
    <div class="pompes-view">
      <ListePompeExtended />
    </div>
  </template>
  
  <script lang="ts">
  import { defineComponent } from 'vue';
  import ListePompeExtended from '@/components/ListePompeExtended.vue';
  
  export default defineComponent({
    components: {
      ListePompeExtended: ListePompeExtended
    }
  });
  </script>
  
  <style scoped>
  .pompes-view {
    padding: 20px;
  }
  </style> 
  