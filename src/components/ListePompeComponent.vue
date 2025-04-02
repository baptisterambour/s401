<template>
  <GridItem>
    <div class="liste-pompe" @click="$emit('aggrandir-pompe')">
      <div v-if="loading" class="loading">
        Chargement des pompes...
      </div>
      <div v-else-if="error" class="error">
        Erreur de chargement des pompes: {{ error }}
      </div>
      <template v-else>
        <div v-if="pompesDesactivees.length > 0" class="alerte-pompes">
          Attention: {{ pompesDesactivees.length }} pompe(s) ne sont pas fonctionnelles.
          <button @click="naviguerVersPompes" class="voir-details">Voir détails</button>
        </div>
        <div v-for="(pompe, index) in listeProduit" :key="index" class="pompe">
          <div class="pompe-header">
            <div :class="['etat', getEtatClass(pompe)]"></div>
            <h3>{{ pompe.nomPompe }}</h3>
          </div>

          <div class="carburant">
            <template v-if="pompe.enFonction && pompe.enUtilisation">
              <div class="utilisation">
                <span>{{ pompe.carburantUtilise }}</span>
                <span>Prix total: {{ calculerPrix(pompe.carburantUtilise) }}€</span>
              </div>
            </template>
            <template v-else>
              <ul>
                <li v-for="carburant in pompe.listeCarburantDisponible" :key="carburant">
                  {{ carburant }}
                </li>
              </ul>
            </template>
          </div>

          <button v-show="pompe.enFonction"
              :class="getButtonClass(pompe)"
              @click="gererPompe(pompe)"
          >
            {{ getButtonText(pompe) }}
          </button>
        </div>
      </template>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem },
  data() {
    return {
      listeProduit: [],
      loading: true,
      error: null,
      pompesDesactivees: []
    };
  },
  methods: {
    getButtonText(pompe) {
      return pompe.enUtilisation ? "Arrêter" : "Payer";
    },
    getButtonClass(pompe) {
      return pompe.enUtilisation ? "arreter" : "payer";
    },
    gererPompe(pompe) {
      console.log(`Action sur la pompe: ${pompe.nomPompe}`);
    },
    calculerPrix(carburant) {
      const prixCarburants = { "SP-95": 1.80, "Ethanol": 0.90, "Kérozène": 3.00, "Électricité": 0.25 };
      return prixCarburants[carburant] ? (prixCarburants[carburant] * 50).toFixed(2) : "N/A";
    },
    getEtatClass(pompe) {
      // Logique pour définir l'état de la pompe
      if (!pompe.enFonction) return "incident";
      if (pompe.enUtilisation) return "utilisation";
      return "enFonction";
    },
    naviguerVersPompes() {
      this.$router.push('/pompes');
    },
    async chargerPompes() {
      this.loading = true;
      this.error = null;
      
      try {
        // Récupérer les pompes depuis l'API
        const response = await fetch('https://linserv-info-01/~pk203743/S401/api/fetchPompes.php');
        
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        // Transformer les données pour correspondre au format attendu par le composant
        this.listeProduit = data.map(pompe => {
          const estFonctionnelle = pompe.type !== 'ELECTRIK'; // Exemple: les pompes ELECTRIK sont désactivées
          
          if (!estFonctionnelle) {
            this.pompesDesactivees.push(pompe.id);
          }
          
          return {
            nomPompe: `Pompe ${pompe.id}`,
            listeCarburantDisponible: pompe.carburants,
            enFonction: estFonctionnelle,
            enUtilisation: false, // Par défaut, aucune pompe n'est en utilisation
            carburantUtilise: null
          };
        });
        
      } catch (error) {
        console.error('Erreur lors du chargement des pompes:', error);
        this.error = error.message;
        
        // En cas d'erreur, utiliser des données statiques
        this.listeProduit = [
          { nomPompe: "Pompe 1", listeCarburantDisponible: ["SP-95", "Ethanol", "Kérozène"], enFonction: true, enUtilisation: false, carburantUtilise: null },
          { nomPompe: "Pompe 2", listeCarburantDisponible: ["Électricité"], enFonction: false, enUtilisation: false, carburantUtilise: null },
          { nomPompe: "Pompe 3", listeCarburantDisponible: ["SP-95", "Ethanol", "Kérozène"], enFonction: true, enUtilisation: true, carburantUtilise: "SP-95" },
          { nomPompe: "Pompe 4", listeCarburantDisponible: ["SP-95", "Ethanol", "Kérozène"], enFonction: true, enUtilisation: false, carburantUtilise: null },
          { nomPompe: "Pompe 5", listeCarburantDisponible: ["SP-95", "Ethanol", "Kérozène"], enFonction: false, enUtilisation: false, carburantUtilise: null },
          { nomPompe: "Pompe 6", listeCarburantDisponible: ["SP-95", "Ethanol", "Kérozène"], enFonction: false, enUtilisation: false, carburantUtilise: null }
        ];
      } finally {
        this.loading = false;
      }
    }
  },
  mounted() {
    this.chargerPompes();
  }
};
</script>

<style>
.liste-pompe {
  display: flex;
  flex-direction: column;
  overflow-x: auto;
  gap: 10px;
  padding: 10px;
  height: calc(100% - 20px);
  white-space: nowrap;
}

.liste-pompe .pompe {
  background: var(--primary-color);
  border: 2px solid var(--base-400);
  border-radius: 10px;
  padding: 10px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 5px;
  width: 150px;
}

.liste-pompe .pompe-header {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
}

.liste-pompe .pompe-header h3 {
  margin: 5px;
}

.liste-pompe .etat {
  width: 20px;
  height: 20px;
  border-radius: 50%;
}

.liste-pompe .etat.enFonction {
  background-color: var(--accent-green);
}

.liste-pompe .etat.utilisation {
  background-color: var(--accent-orange);
}

.liste-pompe .etat.incident {
  background-color: var(--accent-red);
}

.liste-pompe .carburant {
  flex-grow: 1;
  font-weight: normal;
}

.liste-pompe .carburant ul {
  padding: 0 20px;
}

.liste-pompe .utilisation {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.liste-pompe button.arreter {
  background-color: var(--accent-red);
  color: var(--primary-color);
}

.liste-pompe button.incident {
  background-color: var(--accent-orange);
  color: white;
}

.loading, .error {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100%;
  font-style: italic;
  color: var(--base-900);
}

.error {
  color: var(--accent-red);
}

.alerte-pompes {
  background-color: #ffeeba;
  color: #856404;
  padding: 10px;
  margin-bottom: 10px;
  border-radius: 5px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.voir-details {
  background-color: #856404;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 3px;
  cursor: pointer;
}
</style>