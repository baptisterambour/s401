<template>
  <GridItem>
    <div class="caisse-extended">
      <div class="caisse-extended-left">
        <CaisseComponent
            :listeProduit="listeProduit"
            :isCaisseExtended="true"
            :encaissementActive="encaissementActive"
            :montantRestant="montantRestant"
            :paiements="paiements"
            @encaisser="activerEncaissement"
        />
      </div>
      <div class="caisse-extended-right">
        <label>Nom client : {{ clientSelectionne.nomClient }}</label>
        <label>Id client : {{ clientSelectionne.idClient }}</label>
        <input type="search" placeholder="Rechercher un client..." />

        <div class="liste-client">
          <div v-for="client in listeClient" :key="client.idClient" class="client-card">
            <div class="client-column">
              <span class="client-header">CLIENT</span>
              <span class="client-value">{{ client.nomClient }}</span>
            </div>
            <div class="client-column">
              <span class="client-header">ID</span>
              <span class="client-value">{{ client.idClient }}</span>
            </div>
            <div class="client-column">
              <span class="client-header">TÉLÉPHONE</span>
              <span class="client-value">{{ client.telephone }}</span>
            </div>
            <div class="client-column">
              <span class="client-header">EMAIL</span>
              <span class="client-value">{{ client.mail }}</span>
            </div>
          </div>
        </div>

        <div class="encaissement" v-if="encaissementActive">
          <div v-if="montantRestant < 0">
            <h3>Montant à rendre au client : {{ formatCurrency(Math.abs(montantRestant)) }}</h3>
            <button @click="validerRendu">Valider</button>
          </div>

          <div v-else>
            <div v-if="!encaissementTermine">
              <div class="modes-paiement">
                <h3>Sélectionnez le mode de paiement :</h3>
                <button @click="selectionnerPaiement('Carte Bancaire')">Carte Bancaire</button>
                <button @click="selectionnerPaiement('Carte Énergie')">Carte Énergie</button>
                <button @click="selectionnerPaiement('Espèces')">Espèces</button>
              </div>

              <div class="pad-numerique" :class="{ 'visible': modePaiement }">
                <h3>Montant pour {{ modePaiement }}</h3>
                <input type="text" v-model="montantEntre" class="ecran" />
                <div class="boutons">
                  <button v-for="n in 9" :key="n" @click="ajouterChiffre(n)">{{ n }}</button>
                  <button @click="ajouterChiffre('.')">.</button>
                  <button @click="ajouterChiffre(0)">0</button>
                  <button @click="effacerUn">←</button>
                  <button @click="effacer">X</button>
                  <button @click="validerPaiement">V</button>
                </div>
              </div>
            </div>

            <div v-if="encaissementTermine">
              <h3>Le client a été encaissé avec succès !</h3>
              <button @click="retournerGrid">Retour</button>
            </div>
          </div>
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
      clientSelectionne: { idClient: 1, nomClient: "Jean Dupont", telephone: "0612345678", mail: "jean.dupont@email.com" },
      listeClient: [
        { idClient: 1, nomClient: "Jean Dupont", telephone: "0612345678", mail: "jean.dupont@email.com" },
        { idClient: 2, nomClient: "Sophie Martin", telephone: "0698765432", mail: "sophie.martin@email.com" },
        { idClient: 3, nomClient: "Paul Durand", telephone: "0678456123", mail: "paul.durand@email.com" },
        { idClient: 4, nomClient: "Emma Bernard", telephone: "0654321987", mail: "emma.bernard@email.com" },
        { idClient: 5, nomClient: "Lucas Moreau", telephone: "0687654321", mail: "lucas.moreau@email.com" },
        { idClient: 6, nomClient: "Camille Lefevre", telephone: "0632145678", mail: "camille.lefevre@email.com" }
      ],
      modePaiement: null,
      montantEntre: "",
      paiements: [],
      montantRestant: 0,
      encaissementActive: false,
      encaissementTermine: false,
    };
  },
  props: {
    listeProduit: {
      type: Array,
      default: () => []
    }
  },
  methods: {
    activerEncaissement() {
      this.encaissementActive = true;
      const totalPaye = this.paiements.reduce((sum, paiement) => sum + paiement.montant, 0);
      this.montantRestant = this.totalPrix - totalPaye;
    },
    selectionnerPaiement(mode) {
      this.modePaiement = mode;
      this.montantEntre = this.montantRestant.toFixed(2);
    },
    ajouterChiffre(n) {
      if (n === '.' && this.montantEntre.includes('.')) return;
      if (this.montantEntre.includes('.') && this.montantEntre.split('.')[1].length >= 2) return;
      this.montantEntre += n.toString();
    },
    effacerUn() {
      this.montantEntre = this.montantEntre.slice(0, -1);
    },
    effacer() {
      this.montantEntre = "";
    },
    validerPaiement() {
      if (!this.montantEntre || isNaN(this.montantEntre)) return;

      const montantPaye = parseFloat(this.montantEntre);
      this.paiements.push({
        mode: this.modePaiement,
        montant: montantPaye
      });

      const totalPaye = this.paiements.reduce((sum, paiement) => sum + paiement.montant, 0);
      this.montantRestant = this.totalPrix - totalPaye;

      this.montantRestant = Math.round(this.montantRestant * 100) / 100;


      if (Math.abs(this.montantRestant) < 0.01) {
        this.encaissementTermine = true;
      }

      this.modePaiement = null;
      this.montantEntre = "";
    },
    validerRendu() {
      this.montantRestant = 0;
      this.montantEntre = "";
      this.paiements = [];

      this.encaissementTermine = true;
    },
    formatCurrency(value) {
      return value.toFixed(2) + " €";
    },
    retournerGrid() {
      this.encaissementTermine = false;
      this.encaissementActive = false;
      this.montantRestant = 0;
      this.montantEntre = "";
      this.paiements = [];
      this.$emit('retour-grid');
    }
  },
  computed: {
    totalPrix() {
      return this.listeProduit.reduce((sum, produit) => sum + produit.prix*produit.quantite, 0);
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

.caisse-extended .caisse-extended-left .valider {
  display: none;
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
  margin: 10px;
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

.caisse-extended .encaissement {
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  align-items: center;
  padding: 15px;
  background: #f8f9fa;
  border-radius: 10px;
  margin-top: 10px;
  flex-grow: 1;
}

.caisse-extended .modes-paiement {
  display: flex;
  gap: 10px;
}

.caisse-extended .modes-paiement button {
  padding: 10px;
  font-size: 16px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  background: #2D3648;
  color: white;
}

.caisse-extended .pad-numerique {
  width: 100%;
  opacity: 0;
  visibility: hidden;
  height: 0;
  overflow: hidden;
  transition: opacity 0.3s ease, height 0.3s ease;
}

.caisse-extended .pad-numerique.visible {
  opacity: 1;
  visibility: visible;
  height: auto;
}

.caisse-extended .ecran {
  width: 100%;
  padding: 10px;
  font-size: 20px;
  text-align: right;
  border: 1px solid #ccc;
  border-radius: 5px;
  margin-bottom: 10px;
}

.caisse-extended .boutons {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 5px;
  width: 100%;
}

.caisse-extended .boutons button {
  padding: 10px;
  font-size: 18px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  background: #2D3648;
  color: white;
}

.caisse-extended .boutons button:nth-child(13) {
  background: #DA1E28;
  grid-column: 1;
}

.caisse-extended .boutons button:nth-child(14) {
  background: #25A249;
  grid-column: 3;
}
</style>