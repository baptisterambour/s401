<template>
  <div class="grid" :class="{ 'expanded-layout': isExpanded }">
    <component
        v-for="(item, index) in currentLayout"
        :is="item.type"
        :key="index"
        :style="getComponentStyle(item)"
        v-bind="item"
        :listeProduit="listeProduit"
        @retirer-produit="retirerProduit"
        @valider-achat="ouvrirGrandeCaisse"
        @aggrandir-pompe="aggrandirPompe"
        @retour="retourVueDefault"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';

import CaisseComponent from "@/components/CaisseComponent.vue";
import ListePompeExtended from "@/components/ListePompeExtended.vue";
import ListeIncidentsComponent from "@/components/ListeIncidentsComponent.vue";
import CarteEnergieComponent from "@/components/CarteEnergieComponent.vue";
import StocksComponent from "@/components/StocksComponent.vue";
import ListePompeComponent from "@/components/ListePompeComponent.vue";

const layouts = {
  default: [
    { type: CaisseComponent, width: 3, height: 4, index: 1 },
    { type: ListePompeComponent, width: 3, height: 1, index: 4 },
    { type: ListeIncidentsComponent, width: 1, height: 3, index: 10 },
    { type: CarteEnergieComponent, width: 2, height: 2, index: 11 },
    { type: StocksComponent, width: 2, height: 1, index: 23 },
  ],
  expandedA: [
    { type: ListePompeExtended, width: 6, height: 4, index: 1, fullWidth: true },
  ],
};

const currentLayout = ref(layouts.default);
const isExpanded = computed(() => currentLayout.value === layouts.expandedA);
const listeProduit = ref([
  { nomProduit: "Produit 1", prix: 25.25 },
  { nomProduit: "Produit 2", prix: 45.99 },
  { nomProduit: "Produit 3", prix: 10.50 }
]);

const getComponentStyle = (item) => {
  if (item.fullWidth) {
    return {
      gridColumn: '1 / -1',
      gridRow: 'span ' + item.height,
      width: '100%'
    };
  }
  
  return {
    gridColumn: 'span ' + item.width,
    gridRow: 'span ' + item.height
  };
};

const retirerProduit = (index: number) => {
  listeProduit.value.splice(index, 1);
};

const ouvrirGrandeCaisse = () => {
  console.log("Ouverture de la grande caisse...");
  currentLayout.value = layouts.expandedA;
};

const aggrandirPompe = () => {
  console.log("Aggrandissement de la pompe...");
  currentLayout.value = layouts.expandedA;
};

const retourVueDefault = () => {
  currentLayout.value = layouts.default;
};

</script>

<style scoped>
.grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  grid-template-rows: repeat(4, 1fr);
  gap: 10px;
  padding: 0;
  flex-grow: 1;
  height: calc(95vh - 20px);
  width: 100%;
}

.expanded-layout {
  grid-template-columns: 1fr;
  padding: 0;
  margin: 0;
  max-width: 100%;
}

.expanded-layout > :deep(*) {
  width: 100% !important;
  max-width: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
}
</style>