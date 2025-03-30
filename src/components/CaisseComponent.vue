<template>
  <GridItem>
    <div class="caisse">
      <div class="liste-produit">
        <div v-for="(produit, index) in listeProduit" :key="index" class="produit">
          <span class="nom">{{ produit.nomProduit }}</span>
          <span class="prix">{{ produit.prix.toFixed(2) }}€</span>
          <button v-if="!encaissementActive" @click="$emit('retirer-produit', index)" class="retirer">Retirer</button>
        </div>
      </div>

      <div class="search">
        <input type="search" placeholder="Search" class="search-bar"/>
      </div>

      <div class="total">
        <div class="totaux">
          <label>Prix total : {{ totalPrix.toFixed(2) }}€</label>
          <label>Eligible TR : {{ totalEligibleTR.toFixed(2) }}€</label>

          <div v-if="encaissementActive">
            <label class="reste">Reste à payer : {{ montantRestant.toFixed(2) }}€</label>
          </div>

          <div v-for="(paiement, index) in paiements" :key="index" class="paiement-ligne">
            <label class="montant-paye">{{ paiement.mode }} : -{{ paiement.montant.toFixed(2) }}€</label>
          </div>
        </div>

        <button v-if="!isCaisseExtended && !encaissementActive" @click="$emit('valider-achat')" class="valider">Valider ></button>
        <button v-if="isCaisseExtended && !encaissementActive" @click="$emit('encaisser')" class="encaisser">Encaisser</button>
      </div>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem },
  props: {
    listeProduit: {
      type: Array,
      default: () => []
    },
    isCaisseExtended: {
      type: Boolean,
      default: false
    },
    encaissementActive: {
      type: Boolean,
      default: false
    },
    montantRestant: Number,
    paiements: {
      type: Array,
      default: () => []
    }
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

.produit button {
  background-color: var(--base-200);
  color: var(--base-900);
  border: 1px solid var(--base-900);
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

.caisse .paiement-ligne {
  color: #2D3648; /* Couleur pour les paiements */
  margin-top: 5px;
}

.caisse .montant-paye {
  color: #25A249;
}

.caisse .reste {
  color: #34AFF7;
}
</style>
