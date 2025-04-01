<template>
  <div class="list-item" @click="handleClick">
    <span class="stock-indicator" :class="stockColor"></span>
    {{ item.nomProduit }} | Stock: {{ item.qteEnStock}}
  </div>
</template>

<script setup lang="ts">
import { computed,defineProps,defineEmits } from "vue";

const props = defineProps<{ item: { nomProduit: string; qteEnStock: number } }>();
const emit = defineEmits(["select"]);

const stockColor = computed(() => {
  if (props.item.qteEnStock >= 10) return "green";
  if (props.item.qteEnStock >= 5) return "yellow";
  return "red";
});

const handleClick = () => {
  emit("select", props.item); // Envoie l’item cliqué au parent
};

</script>

<style scoped>
.list-item {
  background-color: white;
  padding-left: 10px;
  margin-bottom: 5px;
  cursor: pointer;
  border-radius: 5px;
  transition: background 0.3s;
  display: flex;
  align-items: center;
  gap: 10px;
  height:60px;
  width:95%;
}
.list-item:hover {
  background-color: #ddd;
}

.stock-indicator {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  display: inline-block;
}

/* Couleurs dynamiques */
.green {
  background-color: green;
}
.yellow {
  background-color: yellow;
}
.red {
  background-color: red;
}
</style>
