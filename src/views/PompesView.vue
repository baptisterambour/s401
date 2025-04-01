<template>
  <div class="pompes-view">
    <h1>Gestion des pompes</h1>
    <ListePompesComponent />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ListePompesComponent from '@/components/ListePompesComponent.vue';

export default defineComponent({
  components: {
    ListePompesComponent
  }
});
</script>

<style scoped>
.pompes-view {
  padding: 20px;
}
</style> 