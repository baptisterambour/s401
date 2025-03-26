<template>
  <GridItem>
    <div class="caisse-extended">
      <div class="caisse-extended-left">
        <CaisseComponent :listeProduit="listeProduit" />
      </div>
      <div class="caisse-extended-right">
        <label>Nom client : {{ clientSelectionne.nomClient }}</label>
        <label>Id client : {{ clientSelectionne.idClient }}</label>
        <input type="search" placeholder="Rechercher un client..." />

        <div class="liste-client">
          <!-- Liste des clients avec informations organisées en colonnes -->
          <div
              v-for="client in listeClient"
              :key="client.idClient"
              class="client-card"
          >
            <!-- Colonne CLIENT -->
            <div class="client-column">
              <span class="client-header">CLIENT</span>
              <span class="client-value">{{ client.nomClient }}</span>
            </div>
            <!-- Colonne ID -->
            <div class="client-column">
              <span class="client-header">ID</span>
              <span class="client-value">{{ client.idClient }}</span>
            </div>
            <!-- Colonne TÉLÉPHONE -->
            <div class="client-column">
              <span class="client-header">TÉLÉPHONE</span>
              <span class="client-value">{{ client.telephone }}</span>
            </div>
            <!-- Colonne EMAIL -->
            <div class="client-column">
              <span class="client-header">EMAIL</span>
              <span class="client-value">{{ client.mail }}</span>
            </div>
          </div>
        </div>

        <div class="encaissement">
          <!-- Contenu encaissement ici -->
        </div>
      </div>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";
import CaisseComponent from "@/components/CaisseComponent.vue";

export default {
  components: { CaisseComponent, GridItem },
  data() {
    return {
      clientSelectionne : { idClient: 1, nomClient: "Jean Dupont", telephone: "0612345678", mail: "jean.dupont@email.com" },
      listeClient: [
        { idClient: 1, nomClient: "Jean Dupont", telephone: "0612345678", mail: "jean.dupont@email.com" },
        { idClient: 2, nomClient: "Sophie Martin", telephone: "0698765432", mail: "sophie.martin@email.com" },
        { idClient: 3, nomClient: "Paul Durand", telephone: "0678456123", mail: "paul.durand@email.com" },
        { idClient: 4, nomClient: "Emma Bernard", telephone: "0654321987", mail: "emma.bernard@email.com" },
        { idClient: 5, nomClient: "Lucas Moreau", telephone: "0687654321", mail: "lucas.moreau@email.com" },
        { idClient: 6, nomClient: "Camille Lefevre", telephone: "0632145678", mail: "camille.lefevre@email.com" }
      ]
    };
  },
  props: {
    listeProduit: {
      type: Array,
      default: () => []
    }
  },
  computed: {
    totalPrix() {
      return Array.isArray(this.listeProduit)
          ? this.listeProduit.reduce((sum, produit) => sum + (produit.prix || 0), 0)
          : 0;
    },
    totalEligibleTR() {
      return Array.isArray(this.listeProduit)
          ? this.listeProduit
              .filter(produit => produit.prix < 20)
              .reduce((sum, produit) => sum + (produit.prix || 0), 0)
          : 0;
    }
  }
};
</script>

<style>
.caisse-extended {
  display: flex;
  height: 100%;
}

.caisse-extended .caisse-extended-left {
  flex: 1;
  padding: 10px;
  display: flex;
}

.caisse-extended .caisse-extended-left > * {
  flex: 1;
  height: 100%;
}

.caisse-extended .caisse-extended-right {
  flex: 1;
  padding: 10px;
}

.caisse-extended .liste-client {
  margin-top: 10px;
  border: 1px solid #ddd;
  border-radius: 5px;
  overflow-y: auto;
  max-height: 300px;
  background: white;
}

.caisse-extended .client-card {
  display: flex;
  padding: 15px;
  margin-top: 10px;
  margin-left: 10px;
  margin-right: 10px;
  border-radius: 10px;
  background-color: #EDF0F7;
}

.caisse-extended .client-column {
  flex: 1;
  padding: 10px;
}

.caisse-extended .client-header {
  font-weight: bold;
  display: block;
  margin-bottom: 5px;
}

.caisse-extended .client-value {
  font-size: 14px;
}

.caisse-extended input[type="search"] {
  width: 100%;
  padding: 8px;
  margin-bottom: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
}
</style>
