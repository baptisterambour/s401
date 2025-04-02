<template>
  <div class="grid">

    <component
        v-for="(item, index) in currentLayout"
        :is="item.type || 'div'"
        :key="index"
        v-bind="item"
        :listeProduit="listeProduit"
        @retirer-produit="retirerProduit"
        @valider-achat="ouvrirGrandeCaisse"
        @retour-grid="revenirAuGrid"
        @mise-a-jour-liste="miseAJourListeProduit"
    />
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
  { nomProduit: "Produit 1", codeProduit:123456789, prix: 25.25, quantite: 2 },
  { nomProduit: "Produit 2", codeProduit:789456123, prix: 45.99, quantite: 1 },
  { nomProduit: "Produit 3",codeProduit:987654321, prix: 10.50, quantite: 1 }
]);

const miseAJourListeProduit = (nouvelleListe: any[]) => {
  listeProduit.value = nouvelleListe;
};

const retirerProduit = (index: number) => {
  listeProduit.value.splice(index, 1);
};

const ouvrirGrandeCaisse = () => {
  currentLayout.value = layouts.caisseEtendueLayout;
};

const revenirAuGrid = () => {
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
}
</style>