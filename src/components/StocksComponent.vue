<template>
  <GridItem>
    <div class="stocks">
      <label>Stocks</label>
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

<script>
import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem },
  name: "StocksComponent",
  data() {
    return {
      listeProduit: [
        { nomProduit: "E10", disponible: false, quantiteFaible: true },
        { nomProduit: "Eau minérale 6 x 50cl", disponible: true, quantiteFaible: true },
        { nomProduit: "SP-95", disponible: true, quantiteFaible: true }
      ]
    };
  },
  methods: {
    getEtatClass(produit) {
      if (!produit.disponible) return "rupture";
      if (produit.quantiteFaible) return "quantite-faible";
      return "disponible";
    }
  }
};
</script>

<style>
.stocks {
  display: flex;
  flex-direction: column;
  gap: 10px;
  height: 100%;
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
  padding: 15px;
  border: 2px solid #ddd;
  border-radius: 8px;
  background-color: white;
  margin-top: 2px;
  margin-right: 10px;
  margin-left: 10px;
}

.stocks .produit-header {
  display: flex;
  align-items: center;
  gap: 10px;
}

.stocks .produit-name {
  font-weight: bold;
  font-size: 14px;
}

.stocks .produit-status {
  font-size: 12px;
  color: gray;
}

.stocks .etat {
  width: 15px;
  height: 15px;
  border-radius: 50%;
  background-color: #ccc;
}

.stocks .etat.disponible {
  background-color: #25A249;
}

.stocks .etat.quantite-faible {
  background-color: #F1C21B;
}

.stocks .etat.rupture {
  background-color: #DA1E28;
}
</style>