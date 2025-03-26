<template>
  <div class="container">
    <main class="grid">
      <component
          v-for="(item, index) in currentLayout"
          :is="item.type"
          :key="index"
          v-bind="item"
          :listeProduit="listeProduit"
          @retirer-produit="retirerProduit"
          @valider-achat="ouvrirGrandeCaisse"
      />
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import CaisseComponent from "@/components/CaisseComponent.vue";
import ListePompeComponent from "@/components/ListePompeComponent.vue";
import ListeIncidentsComponent from "@/components/ListeIncidentsComponent.vue";
import CarteEnergieComponent from "@/components/CarteEnergieComponent.vue";
import StocksComponent from "@/components/StocksComponent.vue";
import CaisseEtendueComponent from "@/components/CaisseEtendueComponent.vue";

const layouts = {
  default: [
    { type: CaisseComponent, width: 3, height: 4, index: 1 },
    { type: ListePompeComponent, width: 3, height: 1, index: 4 },
    { type: ListeIncidentsComponent, width: 1, height: 3, index: 10 },
    { type: CarteEnergieComponent, width: 2, height: 2, index: 11 },
    { type: StocksComponent, width: 2, height: 1, index: 23 },
  ],
  caisseEtendueLayout: [
    { type: CaisseEtendueComponent, width: 6, height: 4, index: 1 }
  ],
};

const currentLayout = ref(layouts.default);

const listeProduit = ref([
  { nomProduit: "Produit 1", prix: 25.25 },
  { nomProduit: "Produit 2", prix: 45.99 },
  { nomProduit: "Produit 3", prix: 10.50 }
]);

const retirerProduit = (index: number) => {
  listeProduit.value.splice(index, 1);
};

const ouvrirGrandeCaisse = () => {
  console.log("Ouverture de la grande caisse...");
  currentLayout.value = [...layouts.caisseEtendueLayout]; // Copie pour déclencher la réactivité
};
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