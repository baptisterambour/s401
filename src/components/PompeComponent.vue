<template>
  <div class="pompe-container" :class="{ 'active': pompe.status === 'active' }">
    <!-- En-tête avec numéro et statut -->
    <div class="pompe-header" :class="getStatusClass(pompe.status)">
      <div class="pompe-numero">
        <span class="status-indicator" :class="getStatusClass(pompe.status)"></span>
        Pompe {{ pompe.numero }}
      </div>
      <div class="pompe-type">{{ pompe.type }}</div>
    </div>
    
    <!-- Contenu de la pompe -->
    <div class="pompe-content">
      <!-- Carburants disponibles -->
      <div class="carburants-list">
        <div v-for="(carburant, index) in pompe.carburants" :key="index" 
             class="carburant-item" :class="{ 'selected': carburant.selected }"
             @click="selectCarburant(index)">
          {{ carburant.nom }}
        </div>
      </div>
      
      <!-- Affichage des détails (si disponible) -->
      <div v-if="pompe.details" class="pompe-details">
        <div v-if="pompe.details.sp95" class="detail-item">
          <div>SP 95 : {{ pompe.details.sp95 }}L</div>
          <div>Total : {{ pompe.details.total }}</div>
        </div>
        
        <div v-if="pompe.details.quantite" class="detail-quantite">
          <div>Quantité</div>
          <div class="quantite-value">{{ pompe.details.quantite }}</div>
        </div>
        
        <div v-if="pompe.details.montant" class="detail-montant">
          <div>Montant</div>
          <div class="montant-value">{{ pompe.details.montant }}</div>
        </div>
      </div>
      
      <!-- Historique des transactions -->
      <div v-if="showHistorique && pompe.historique" class="pompe-historique">
        <h4>Historique des transactions</h4>
        <table>
          <thead>
            <tr>
              <th>Type</th>
              <th>Qté (en L)</th>
              <th>Total (en €)</th>
              <th>Heure</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(transaction, index) in pompe.historique" :key="index">
              <td>{{ transaction.type }}</td>
              <td>{{ transaction.quantite }}</td>
              <td>{{ transaction.total }}</td>
              <td>{{ transaction.heure }}</td>
            </tr>
          </tbody>
        </table>
        <button class="btn btn-secondary btn-block" @click="toggleHistorique">Retour</button>
      </div>
    </div>
    
    <!-- Pied de pompe avec boutons d'action -->
    <div class="pompe-footer">
      <div v-if="pompe.incident" class="incident-alert">
        <div class="incident-icon">⚠️</div>
        <div class="incident-info">
          <div>Incident {{ pompe.incident.numero }}</div>
          <div>{{ pompe.incident.details }}</div>
        </div>
      </div>
      
      <div v-else-if="!showHistorique" class="pompe-actions">
        <button v-if="pompe.actions?.creer" class="btn btn-danger" @click="creerIncident">Créer Incident</button>
        <button v-if="pompe.actions?.arreter" class="btn btn-secondary" @click="arreterPompe">Arrêter</button>
        <button v-if="pompe.actions?.payer" class="btn btn-primary" @click="payerCarburant">Payer</button>
        <button v-if="pompe.actions?.historique && pompe.historique" class="btn btn-info" @click="toggleHistorique">Historique</button>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue';
import GridItem from './GridItem.vue';

// Définir les interfaces pour les types de données
interface Carburant {
  nom: string;
  selected: boolean;
}

interface Transaction {
  type: string;
  quantite: string;
  total: string;
  heure: string;
}

interface Incident {
  numero: number;
  details: string;
}

interface PompeActions {
  creer: boolean;
  arreter: boolean;
  payer: boolean;
  historique: boolean;
}

interface PompeDetails {
  sp95?: string;
  total?: string;
  quantite?: string;
  montant?: string;
}

interface Pompe {
  numero: number;
  type: string;
  status: string;
  carburants: Carburant[];
  details: PompeDetails | null;
  historique: Transaction[] | null;
  incident: Incident | null;
  actions: PompeActions | null;
}

export default defineComponent({
  extends: GridItem,
  props: {
    pompeId: {
      type: Number,
      required: true
    }
  },
  setup(props, { emit }) {
    const pompe = ref<Pompe>({
      numero: props.pompeId,
      type: 'SP-94',
      status: 'active', // active, inactive, error
      carburants: [
        { nom: 'Ethaneaol', selected: true },
        { nom: 'Kerozen', selected: false },
        { nom: 'Retour', selected: false }
      ],
      details: null,
      historique: [
        { type: 'SP-95', quantite: '34', total: '78.62', heure: '08:35' },
        { type: 'SP-95', quantite: '34', total: '78.62', heure: '08:35' },
        { type: 'SP-95', quantite: '34', total: '78.62', heure: '08:35' },
        { type: 'SP-95', quantite: '34', total: '78.62', heure: '08:35' },
        { type: 'SP-95', quantite: '34', total: '78.62', heure: '08:35' }
      ],
      incident: null,
      actions: {
        creer: true,
        arreter: false,
        payer: false,
        historique: true
      }
    });
    
    const showHistorique = ref(false);

    // Fonction pour récupérer les données de la pompe depuis la BD
    const fetchPompeData = async () => {
      try {
        // Code commenté pour la future implémentation avec la BD
        /*
        const response = await fetch(`https://linserv-info-01/~pk203743/S401/fetchPompe.php?id=${props.pompeId}`);
        const data = await response.json();
        
        if (data) {
          pompe.value = {
            numero: data.numero,
            type: data.type,
            status: data.status,
            carburants: data.carburants,
            details: data.details,
            historique: data.historique,
            incident: data.incident,
            actions: data.actions
          };
        }
        */
        
        // Simulation de différentes configurations de pompes pour l'affichage
        if (props.pompeId === 1) {
          // Pompe active avec historique
          pompe.value.status = 'active';
          pompe.value.type = 'SP-94';
        } else if (props.pompeId === 2) {
          // Pompe électrique inactive
          pompe.value.status = 'inactive';
          pompe.value.type = 'ELECTRIK';
          pompe.value.historique = null;
        } else if (props.pompeId === 3) {
          // Pompe avec détails SP95
          pompe.value.status = 'active';
          pompe.value.type = 'SP 95';
          pompe.value.details = {
            sp95: '72L',
            total: '112.36€'
          };
          pompe.value.historique = null;
        } else if (props.pompeId === 4) {
          // Pompe avec détails quantité et montant
          pompe.value.status = 'active';
          pompe.value.type = 'SP-94';
          pompe.value.details = {
            quantite: '34',
            montant: '4X_SP-94 = 112.36€'
          };
          pompe.value.historique = null;
          pompe.value.actions!.payer = true;
          pompe.value.actions!.arreter = true;
        } else if (props.pompeId === 5) {
          // Pompe avec incident
          pompe.value.status = 'error';
          pompe.value.type = 'ELECTRIK';
          pompe.value.historique = null;
          pompe.value.incident = {
            numero: 12,
            details: 'Non-résolue'
          };
          pompe.value.actions = null;
        }
      } catch (error) {
        console.error("Erreur lors de la récupération des données de la pompe", error);
      }
    };

    const getStatusClass = (status: string) => {
      switch (status) {
        case 'active':
          return 'status-active';
        case 'inactive':
          return 'status-inactive';
        case 'error':
          return 'status-error';
        default:
          return '';
      }
    };
    
    const selectCarburant = (index: number) => {
      pompe.value.carburants.forEach((carb, i) => {
        carb.selected = i === index;
      });
    };
    
    const toggleHistorique = () => {
      showHistorique.value = !showHistorique.value;
    };
    
    const creerIncident = () => {
      // Code pour créer un incident
      console.log('Création d\'incident pour la pompe', props.pompeId);
      // Ici on pourrait ouvrir une modal pour saisir les détails de l'incident
    };
    
    const arreterPompe = () => {
      // Code pour arrêter la pompe
      console.log('Arrêt de la pompe', props.pompeId);
      // Ici on pourrait émettre un événement pour ouvrir la modal de remboursement
      emit('open-modal', props.pompeId, '12.36€');
    };
    
    const payerCarburant = () => {
      // Code pour payer le carburant
      console.log('Paiement pour la pompe', props.pompeId);
      // Ici on pourrait rediriger vers une page de paiement
    };

    onMounted(() => {
      fetchPompeData();
    });

    return {
      pompe,
      showHistorique,
      getStatusClass,
      selectCarburant,
      toggleHistorique,
      creerIncident,
      arreterPompe,
      payerCarburant
    };
  }
});
</script>

<style scoped>
.pompe-container {
  display: flex;
  flex-direction: column;
  height: 450px;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  background-color: white;
}

.pompe-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  background-color: #2c3e50;
  color: white;
  font-weight: bold;
}

.status-indicator {
  display: inline-block;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  margin-right: 8px;
}

.status-active {
  background-color: #2ecc71;
}

.status-inactive {
  background-color: #95a5a6;
}

.status-error {
  background-color: #e74c3c;
}

.pompe-content {
  flex: 1;
  padding: 15px;
  background-color: white;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.carburants-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 15px;
}

.carburant-item {
  padding: 10px 15px;
  background-color: #f8f9fa;
  border: 1px solid #dee2e6;
  text-align: center;
  cursor: pointer;
  transition: all 0.2s;
  border-radius: 4px;
}

.carburant-item:hover {
  background-color: #e9ecef;
}

.carburant-item.selected {
  background-color: #2c3e50;
  color: white;
  font-weight: bold;
}

.pompe-details {
  margin-top: 15px;
  padding: 15px;
  background-color: #f8f9fa;
  border-radius: 4px;
  border: 1px solid #dee2e6;
}

.detail-item, .detail-quantite, .detail-montant {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
  font-size: 1.1em;
}

.quantite-value, .montant-value {
  font-weight: bold;
}

.pompe-historique {
  margin-top: 15px;
  padding: 15px;
  background-color: #f8f9fa;
  border-radius: 4px;
  border: 1px solid #dee2e6;
  flex: 1;
}

.pompe-historique h4 {
  margin-top: 0;
  margin-bottom: 10px;
  text-align: center;
}

.pompe-historique table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 15px;
}

.pompe-historique th, .pompe-historique td {
  padding: 8px;
  text-align: center;
  border-bottom: 1px solid #dee2e6;
}

.pompe-historique th {
  background-color: #e9ecef;
  font-weight: bold;
}

.pompe-footer {
  padding: 15px;
  background-color: #f8f9fa;
  border-top: 1px solid #dee2e6;
}

.pompe-actions {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  gap: 10px;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.2s;
}

.btn-block {
  display: block;
  width: 100%;
}

.btn-primary {
  background-color: #3498db;
  color: white;
}

.btn-primary:hover {
  background-color: #2980b9;
}

.btn-secondary {
  background-color: #7f8c8d;
  color: white;
}

.btn-secondary:hover {
  background-color: #6c7a7d;
}

.btn-danger {
  background-color: #e74c3c;
  color: white;
}

.btn-danger:hover {
  background-color: #c0392b;
}

.btn-info {
  background-color: #2c3e50;
  color: white;
}

.btn-info:hover {
  background-color: #1a252f;
}

.incident-alert {
  display: flex;
  align-items: center;
  padding: 12px;
  background-color: #fff3cd;
  border: 1px solid #ffeeba;
  border-radius: 4px;
}

.incident-icon {
  font-size: 1.5em;
  margin-right: 15px;
}

.incident-info {
  font-weight: bold;
}
</style> 