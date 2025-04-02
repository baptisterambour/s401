<template>
    <div class="pompe-container" :class="{ 
      'active': pompe.status === 'active',
      'in-use': pompe.status === 'in-use',
      'waiting-payment': pompe.status === 'waiting-payment'
    }">
      <!-- Contenu de la pompe -->
      <div class="pompe-content">
        <!-- Titre de la pompe centré avec indicateur d'état -->
        <div class="pompe-titre">
          <span class="status-indicator" :class="getStatusClass(pompe.status)"></span>
          <span>Pompe {{ pompe.numero }}</span>
        </div>
        
        <!-- Carburants disponibles (toujours visibles, même avec historique) -->
        <div v-if="pompe.type !== 'ELECTRIK' && pompe.status === 'active'" class="carburants-list">
          <div v-for="(carburant, index) in pompe.carburants" :key="index" 
               class="carburant-item" 
               :class="{ 'selected': carburant === pompe.selectedCarburant }"
               @click="selectCarburant(index)">
            {{ carburant }}
          </div>
        </div>
        <div v-else-if="pompe.type === 'ELECTRIK'" class="carburant-item disabled">
          ELECTRIK
        </div>
        
        <!-- Bouton Retour (visible uniquement quand l'historique est affiché) -->
        <div v-if="showHistorique" class="pompe-actions retour-button">
          <button class="btn btn-secondary" @click="toggleHistorique">Retour</button>
        </div>
        
        <!-- Affichage conditionnel : soit l'historique, soit la quantité/détails -->
        <div v-if="showHistorique && pompe.historique" class="pompe-historique">
          <table>
            <thead>
              <tr>
                <th @click="sortHistorique('type')">Type</th>
                <th @click="sortHistorique('quantite')">Qté (en L)</th>
                <th @click="sortHistorique('total')">Total (en €)</th>
                <th @click="sortHistorique('heure')">Heure</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(transaction, index) in pompe.historique" :key="index">
                <td>{{ transaction.type }}</td>
                <td>{{ transaction.quantite }}</td>
                <td class="total-cell">
                  {{ transaction.total }}
                  <span class="payment-type">{{ transaction.typePaiement || 'Carte' }}</span>
                </td>
                <td>{{ transaction.heure }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Si l'historique n'est pas affiché, montrer la quantité ou les détails -->
        <div v-else>
          <!-- Zone de quantité pour les pompes actives -->
          <div v-if="pompe.status === 'active'" class="pompe-quantite">
            <label for="quantite">Quantité : </label>
            <div class="input-group">
              <input type="number" id="quantite" v-model="quantiteInput" placeholder="Entrez la quantité" class="form-control">
              <button class="btn btn-secondary" @click="demarrerUtilisation">Démarrer</button>
            </div>
          </div>
          
          <!-- Affichage des détails en cours d'utilisation -->
          <div v-if="pompe.status === 'in-use' && pompe.details" class="pompe-details in-use">
            <div class="detail-item">
              <div>{{ pompe.selectedCarburant || pompe.type }} : {{ pompe.details.quantite }}L</div>
              <div>Total : {{ pompe.details.montant }}</div>
            </div>
          </div>
          
          <!-- Affichage des détails en attente de paiement -->
          <div v-if="pompe.status === 'waiting-payment' && pompe.details" class="pompe-details waiting-payment">
            <div class="detail-item">
              <div>{{ pompe.selectedCarburant || pompe.type }} : {{ pompe.details.quantite }}L</div>
              <div>Total : {{ pompe.details.montant }}</div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Pied de pompe avec boutons d'action -->
      <div class="pompe-footer">
        <div v-if="pompe.incident" class="incident-alert">
          <div class="incident-icon"></div>
          <div class="incident-info">
            <div>Incident {{ pompe.incident.numero }}</div>
            <div>{{ pompe.incident.details }}</div>
          </div>
        </div>
        
        <!-- Boutons d'action uniquement si l'historique n'est pas affiché -->
        <div v-if="!showHistorique" class="pompe-actions">
          <button v-if="(pompe.status === 'active' || pompe.status === 'in-use' || pompe.status === 'waiting-payment') && pompe.actions?.creer" class="btn btn-danger" @click="creerIncident">Créer incident</button>
          <button v-if="pompe.status === 'in-use' && pompe.actions?.arreter" class="btn btn-secondary" @click="arreterPompe">Arrêter</button>
          <button v-if="pompe.status === 'waiting-payment' && pompe.actions?.payer" class="btn btn-primary" @click="payerCarburant">Payer</button>
          <button v-if="pompe.historique" class="btn btn-info" @click="toggleHistorique">Historique</button>
        </div>
      </div>
    </div>
  </template>
  
  <script lang="ts">
  import { defineComponent, ref, onMounted } from 'vue';
  import { PropType } from 'vue';
  
  // Définir les interfaces pour les types de données
  interface Transaction {
    type: string;
    quantite: string;
    total: string;
    heure: string;
    typePaiement?: string;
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
    carburants: string[];
    selectedCarburant: string;
    details: PompeDetails | null;
    historique: Transaction[] | null;
    incident: Incident | null;
    actions: PompeActions | null;
  }
  
  export default defineComponent({
    name: 'PompeComponent',
    props: {
      pompeId: {
        type: Number,
        required: true
      },
      carburantsList: {
        type: Array as PropType<string[]>,
        required: true,
        default: () => []
      }
    },
    setup(props) {
      const pompe = ref<Pompe>({
        numero: props.pompeId,
        type: 'SP-94',
        status: 'active', // active, inactive, error, in-use, waiting-payment
        carburants: props.carburantsList,
        selectedCarburant: props.carburantsList.length > 0 ? props.carburantsList[0] : '',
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
      const quantiteInput = ref('');
      const sortField = ref('');
      const sortOrder = ref('asc');
  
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
              selectedCarburant: data.carburants.length > 0 ? data.carburants[0] : '',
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
            if (pompe.value.carburants.length === 0) {
              pompe.value.carburants = ['SP-94', 'Ethaneaul', 'Kerozen'];
              pompe.value.selectedCarburant = 'SP-94';
            }
          } else if (props.pompeId === 2) {
            // Pompe électrique inactive avec historique
            pompe.value.status = 'inactive';
            pompe.value.type = 'ELECTRIK';
            pompe.value.carburants = [];
            pompe.value.selectedCarburant = '';
            pompe.value.historique = [
              { type: 'ELECTRIK', quantite: '45', total: '25.50', heure: '14:22' },
              { type: 'ELECTRIK', quantite: '32', total: '18.20', heure: '10:15' },
              { type: 'ELECTRIK', quantite: '60', total: '32.80', heure: '08:45' }
            ];
            pompe.value.actions = {
              creer: false,
              arreter: false,
              payer: false,
              historique: true
            };
          } else if (props.pompeId === 3) {
            // Pompe en cours d'utilisation avec détails SP95
            pompe.value.status = 'in-use';
            pompe.value.type = 'SP 95';
            if (pompe.value.carburants.length === 0) {
              pompe.value.carburants = ['SP-95', 'SP-98', 'Diesel'];
              pompe.value.selectedCarburant = 'SP-95';
            }
            pompe.value.details = {
              quantite: '72',
              montant: '112.36€'
            };
            pompe.value.actions = {
              creer: true,
              arreter: true,
              payer: false,
              historique: true
            };
          } else if (props.pompeId === 4) {
            // Pompe avec détails quantité et montant en attente de paiement
            pompe.value.status = 'waiting-payment';
            pompe.value.type = 'SP-94';
            if (pompe.value.carburants.length === 0) {
              pompe.value.carburants = ['SP-94', 'Ethaneaul', 'Kerozen'];
              pompe.value.selectedCarburant = 'SP-94';
            }
            pompe.value.details = {
              quantite: '34',
              montant: '112.36€'
            };
            pompe.value.actions = {
              creer: true,
              arreter: false,
              payer: true,
              historique: true
            };
          } else if (props.pompeId === 5) {
            // Pompe avec incident mais avec historique
            pompe.value.status = 'error';
            pompe.value.type = 'ELECTRIK';
            pompe.value.carburants = [];
            pompe.value.selectedCarburant = '';
            pompe.value.historique = [
              { type: 'ELECTRIK', quantite: '38', total: '21.50', heure: '11:42' },
              { type: 'ELECTRIK', quantite: '27', total: '15.30', heure: '09:15' }
            ];
            pompe.value.incident = {
              numero: 12,
              details: 'Non-résolue'
            };
            pompe.value.actions = {
              creer: false,
              arreter: false,
              payer: false,
              historique: true
            };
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
          case 'in-use':
            return 'status-in-use';
          case 'waiting-payment':
            return 'status-waiting-payment';
          default:
            return '';
        }
      };
      
      const selectCarburant = (index: number) => {
        if (index >= 0 && index < pompe.value.carburants.length) {
          pompe.value.selectedCarburant = pompe.value.carburants[index];
        }
      };
      
      const toggleHistorique = () => {
        showHistorique.value = !showHistorique.value;
      };
      
      const demarrerUtilisation = () => {
        const quantite = quantiteInput.value;
        if (quantite && !isNaN(Number(quantite)) && Number(quantite) > 0) {
          // Calculer un prix estimatif basé sur la quantité (ici à 1.65€ le litre)
          const prixUnitaire = 1.65;
          const total = (Number(quantite) * prixUnitaire).toFixed(2) + '€';
          
          // Mettre à jour les détails de la pompe
          pompe.value.status = 'in-use';
          pompe.value.details = {
            quantite: quantite,
            montant: total
          };
          
          // Mettre à jour les actions disponibles
          pompe.value.actions = {
            creer: true,
            arreter: true,
            payer: false,
            historique: true
          };
          
          quantiteInput.value = '';
        }
      };
      
      const arreterPompe = () => {
        if (pompe.value.status === 'in-use' && pompe.value.details) {
          // Passer la pompe en attente de paiement
          pompe.value.status = 'waiting-payment';
          
          // Mettre à jour les actions disponibles
          pompe.value.actions = {
            creer: true,
            arreter: false,
            payer: true,
            historique: true
          };
          
          console.log('Arrêt de la pompe', props.pompeId);
        }
      };
      
      const sortHistorique = (field: keyof Transaction) => {
        // Si on clique sur le même champ, on inverse l'ordre
        if (sortField.value === field) {
          sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
        } else {
          sortField.value = field;
          sortOrder.value = 'asc';
        }
        
        // Trier l'historique selon le champ et l'ordre choisis
        if (pompe.value.historique) {
          pompe.value.historique.sort((a: Transaction, b: Transaction) => {
            let comparison = 0;
            
            // Pour les quantités et totaux, convertir en nombres
            if (field === 'quantite' || field === 'total') {
              const valA = parseFloat(a[field].toString().replace(/[^\d.-]/g, ''));
              const valB = parseFloat(b[field].toString().replace(/[^\d.-]/g, ''));
              comparison = valA - valB;
            } else if (field === 'type' || field === 'heure') {
              // Pour les textes obligatoires, comparer alphabétiquement
              comparison = a[field].localeCompare(b[field]);
            } else if (field === 'typePaiement' && a[field] && b[field]) {
              // Pour typePaiement qui est optionnel, vérifier qu'il existe
              comparison = a[field].localeCompare(b[field]);
            }
            
            // Inverser l'ordre si nécessaire
            return sortOrder.value === 'asc' ? comparison : -comparison;
          });
        }
      };
  
      const payerCarburant = () => {
        // Une fois le paiement effectué, remettre la pompe en mode actif
        if (pompe.value.status === 'waiting-payment') {
          // Déterminer aléatoirement le type de paiement
          const typesPaiement = ['Carte', 'Espèces', 'Chèque', 'Mobile'];
          const typePaiement = typesPaiement[Math.floor(Math.random() * typesPaiement.length)];
          
          // Enregistrer la transaction dans l'historique
          const transaction = {
            type: pompe.value.selectedCarburant,
            quantite: pompe.value.details?.quantite || '0',
            total: pompe.value.details?.montant || '0€',
            heure: new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }),
            typePaiement: typePaiement
          };
          
          // Ajouter la transaction à l'historique
          if (!pompe.value.historique) {
            pompe.value.historique = [];
          }
          pompe.value.historique.unshift(transaction);
          
          // Remettre la pompe en mode actif
          pompe.value.status = 'active';
          pompe.value.details = null;
          
          // Mettre à jour les actions disponibles
          pompe.value.actions = {
            creer: true,
            arreter: false,
            payer: false,
            historique: true
          };
          
          console.log('Paiement effectué pour la pompe', props.pompeId);
        }
      };
  
      const creerIncident = () => {
        // Générer un numéro d'incident aléatoire
        const numeroIncident = Math.floor(Math.random() * 100) + 1;
        
        // Créer l'incident
        pompe.value.incident = {
          numero: numeroIncident,
          details: 'Non-résolue'
        };
        
        // Passer la pompe en mode erreur, quel que soit son état actuel
        pompe.value.status = 'error';
        
        // Mettre à jour les actions disponibles
        pompe.value.actions = {
          creer: false,
          arreter: false,
          payer: false,
          historique: true
        };
        
        console.log('Création d\'incident pour la pompe', props.pompeId);
      };
  
      onMounted(() => {
        fetchPompeData();
      });
  
      return {
        pompe,
        showHistorique,
        quantiteInput,
        getStatusClass,
        selectCarburant,
        toggleHistorique,
        demarrerUtilisation,
        creerIncident,
        arreterPompe,
        payerCarburant,
        sortHistorique,
        sortField,
        sortOrder
      };
    }
  });
  </script>
  
  <style scoped>
  .pompe-container {
    display: flex;
    flex-direction: column;
    height: 700px;
    border: 1px solid #454D5E;
    border-radius: 8px;
    overflow-y: auto;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    background-color: #EDF0F7;
    padding: 15px;
  }
  
  .pompe-titre {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2em;
    font-weight: bold;
    margin-bottom: 20px;
    color: #2D3648;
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
  
  .status-in-use {
    background-color: #f1c40f;
  }
  
  .status-waiting-payment {
    background-color: #2ecc71;
  }
  
  .carburants-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 15px;
  }
  
  .carburant-item {
    padding: 2px 15px;
    background-color: transparent;
    border: 1px solid #2D3648;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    border-radius: 4px;
    color: #2D3648;
  }
  
  .carburant-item:hover {
    background-color: rgba(45, 54, 72, 0.1);
  }
  
  .carburant-item.selected {
    background-color: #2D3648;
    color: white;
    font-weight: bold;
  }
  
  .carburant-item.disabled {
    background-color: transparent;
    color: #95a5a6;
    border-color: #95a5a6;
    cursor: not-allowed;
    opacity: 0.7;
    pointer-events: none;
  }
  
  .pompe-quantite {
    margin-top: 15px;
    padding: 15px;
    background-color: white;
    border-radius: 4px;
  }
  
  .input-group {
    display: flex;
    margin-top: 5px;
  }
  
  .form-control {
    flex: 1;
    padding: 8px;
    border: 1px solid #ced4da;
    border-radius: 4px 0 0 4px;
  }
  
  .input-group .btn {
    border-radius: 0 4px 4px 0;
  }
  
  .pompe-details {
    margin-top: 10px;
    margin-bottom: 10px;
  }
  
  .detail-item {
    font-size: 1.1em;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  
  .pompe-historique {
    margin-top: 0;
    flex: 1;
    min-height: calc(100% - 180px);
    overflow-y: auto;
    background-color: white;
    border-radius: 8px;
    padding: 8px;
  }
  
  .pompe-historique table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
  }
  
  .pompe-historique th {
    background-color: #f8f9fa;
    font-weight: bold;
    color: #2D3648;
    padding: 8px 4px;
    text-align: center;
    cursor: pointer;
    border-bottom: 1px solid #dee2e6;
    transition: background-color 0.2s;
    white-space: nowrap;
  }
  
  .pompe-historique th:hover {
    background-color: #e9ecef;
  }
  
  .pompe-historique td {
    padding: 8px 4px;
    text-align: center;
    border-bottom: 1px solid #f1f1f1;
    background-color: white;
  }
  
  .total-cell {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }
  
  .payment-type {
    font-size: 0.7em;
    color: #95a5a6;
    margin-top: 2px;
  }
  
  .pompe-footer {
    margin-top: auto;
  }
  
  .pompe-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  
  .btn {
    padding: 5px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.2s;
    text-align: center;
  }
  
  .btn-block {
    display: block;
    width: 100%;
  }
  
  .btn-primary, .btn-secondary, .btn-info {
    background-color: #2D3648;
    color: white;
  }
  
  .btn-primary:hover, .btn-secondary:hover, .btn-info:hover {
    background-color: #1a2130;
  }
  
  .btn-danger {
    background-color: #e74c3c;
    color: white;
  }
  
  .btn-danger:hover {
    background-color: #c0392b;
  }
  
  .incident-alert {
    display: flex;
    align-items: flex-start;
    padding: 12px;
    background-color: #EDF0F7;
    border: 1px solid #454D5E;
    border-radius: 8px;
    margin-bottom: 15px;
  }
  
  .incident-icon {
    font-size: 1.2em;
    margin-right: 10px;
    color: #e74c3c;
    width: 20px;
    height: 20px;
    transform: rotate(45deg);
    background-color: #e74c3c;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .incident-info {
    font-weight: bold;
    display: flex;
    flex-direction: column;
    gap: 5px;
  }
  
  .incident-info div:first-child {
    color: #2D3648;
  }
  
  .incident-info div:last-child {
    color: #7f8c8d;
    font-size: 0.9em;
  }
  
  .pompe-details.in-use, .pompe-details.waiting-payment {
    background-color: transparent;
    border: none;
    padding: 0;
  }
  
  .retour-button {
    margin-top: 10px;
    margin-bottom: 10px;
  }
  </style> 
  