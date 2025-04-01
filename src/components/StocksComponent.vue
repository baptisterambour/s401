<template>
  <GridItem>
    <div class="stocks">
      <h2>Stocks</h2>
      <div class="produits-list">
        <div v-for="(produit, index) in listeProduit" :key="index" class="produit">
          <div class="produit-header">
            <div :class="['etat', getEtatClass(produit)]"></div>
            <span class="produit-name">{{ produit.nomProduit }}</span>
          </div>
          <div class="produit-status">
            <span>{{ produit.disponible ? (produit.quantiteFaible ? 'Stock faible' : 'Disponible') : 'Rupture' }}</span>
          </div>
        </div>
      </div>
    </div>
  </GridItem>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import GridItem from "@/components/GridItem.vue";

interface Produit {
  nomProduit: string;
  disponible: boolean;
  quantiteFaible: boolean;
}

const listeProduit = ref<Produit[]>([
  { nomProduit: "E10", disponible: false, quantiteFaible: true },
  { nomProduit: "Eau minérale 6 x 50cl", disponible: true, quantiteFaible: true },
  { nomProduit: "SP-95", disponible: true, quantiteFaible: true }
]);

const getEtatClass = (produit: Produit) => {
  if (!produit.disponible) return "rupture";
  if (produit.quantiteFaible) return "quantite-faible";
  return "disponible";
};
</script>

<style>
.stocks {
  display: flex;
  flex-direction: column;
  gap: 10px;
  height: 100%;
  padding: 0 10px;
}

.stocks label {
  margin-top: 10px;
  margin-left: 10px;
  font-weight: bold;
}

.stocks .produits-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
  overflow-y: auto;
  flex-grow: 1;
  max-height: 100%;
  height: 0;
}

.stocks .produit {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 5px;
  padding: 10px;
  border: 2px solid var(--base-400);
  border-radius: 8px;
  background-color: var(--primary-color);
  margin-top: 2px;
}

.stocks .produit-header {
  display: flex;
  align-items: center;
  gap: 10px;
}

.stocks .produit-name {
  font-weight: bold;
  font-size: 16px;
}

.stocks .produit-status {
  font-size: 12px;
}

.stocks .etat {
  width: 15px;
  height: 15px;
  border-radius: 50%;
  background-color: var(--primary-color);
}

.stocks .etat.disponible {
  background-color: var(--accent-green);
}

.stocks .etat.quantite-faible {
  background-color: var(--accent-orange);
}

.stocks .etat.rupture {
  background-color: var(--accent-red);
}
</style>