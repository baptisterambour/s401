<template>
  <GridItem>
    <div class="caisse">
      <div class="liste-produit">
        <div v-for="(produit, index) in listeProduit" :key="index" class="produit">
          <span class="nom">{{ produit.nomProduit }}</span>
          <span class="prix">{{ produit.prix.toFixed(2) }}€</span>
          <button @click="retirerProduit(index)">Retirer</button>
        </div>
      </div>

      <div class="search">
        <input type="search" placeholder="Search" class="search-bar"/>
      </div>
      <div class="total">
        <div class="totaux">
          <label>Prix total : {{ totalPrix.toFixed(2) }}€</label>
          <label>Eligible TR : {{ totalEligibleTR.toFixed(2) }}€</label>
        </div>
        <button>Valider ></button>
      </div>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem },
  data() {
    return {
      listeProduit: [
        { nomProduit: "Produit 1", prix: 25.25 },
        { nomProduit: "Produit 2", prix: 45.99 },
        { nomProduit: "Produit 3", prix: 10.50 }
      ]
    };
  },
  computed: {
    totalPrix() {
      return this.listeProduit.reduce((sum, produit) => sum + produit.prix, 0);
    },
    totalEligibleTR() {
      return this.listeProduit
          .filter(produit => produit.prix < 20)
          .reduce((sum, produit) => sum + produit.prix, 0);
    }
  },
  methods: {
    retirerProduit(index) {
      this.listeProduit.splice(index, 1);
    }
  }
};
</script>

<style>
.caisse {
  display: flex;
  flex-direction: column;
  height: 100%;
}

.caisse .liste-produit {
  flex-grow: 1;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 10px;
  border: 1px solid var(--base-900);
  margin: 10px;
}

.caisse .produit {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px;
  border-bottom: 1px solid var(--base-600);
}

.produit button {
  background-color: var(--base-200);
  color: var(--base-900);
  border: 1px solid var(--base-900);
}

.caisse .nom {
  flex: 1;
}

.caisse .prix {
  margin-right: 10px;
}

.caisse .search {
  margin: 10px;
}

.caisse .search-bar {
  width: 100%;
  padding: 8px;
  margin-bottom: 10px;
  box-sizing: border-box;
}

.caisse .total {
  display: flex;
  align-items: stretch;
  justify-content: space-between;
  padding: 10px;
  border: 1px solid var(--base-900);
  background: var(--primary-color);
  margin: 0 10px 10px;
}

.total button {
  padding: 20px 30px;
}

.caisse .totaux {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

</style>
