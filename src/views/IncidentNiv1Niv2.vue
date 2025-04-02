<template>
  <div class="incidents-container">
    <div class="incidents-layout">
      <!-- Panneau de gauche : Liste des incidents -->
      <div class="incidents-list-panel">
        <div class="incidents-header">
          <h2>Incidents</h2>
          <div class="filter-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
          </div>
        </div>
        
        <div class="incidents-list">
          <div v-if="loading" class="list-loading-indicator">
            Chargement des incidents...
          </div>
          
          <template v-else>
            <div 
              v-for="incident in incidents" 
              :key="incident.idIncident" 
              class="incident-item"
              :class="{
                'selected': selectedIncident && selectedIncident.idIncident === incident.idIncident
              }"
              @click="selectIncident(incident)"
            >
              <div 
                class="incident-marker" 
                :class="{
                  'niveau-1': incident.niveauIncident === 1,
                  'niveau-2': incident.niveauIncident === 2,
                  'niveau-3': incident.niveauIncident === 3
                }"
              ></div>
              <div class="incident-content">
                <div class="incident-title">{{ incident.intitule }}</div>
                <div class="incident-date">{{ formatDate(incident.date) }}</div>
                <div class="incident-status" :class="{'resolved': incident.status}">
                  {{ incident.status ? 'Résolu' : 'Non résolu' }}
                </div>
              </div>
              <div class="incident-time">{{ getTimeAgo(incident.date, incident.heure) }}</div>
            </div>
            
            <div v-if="incidents.length === 0" class="no-incidents-message">
              Aucun incident signalé
            </div>
          </template>
        </div>
      </div>

      <!-- Panneau de droite : Détails de l'incident -->
      <div v-if="selectedIncident" class="incident-details-panel">
        <div class="incident-details-header">
          <h2>{{ selectedIncident.intitule }}</h2>
          <span class="incident-timestamp">
            Signalé il y a {{ getTimeAgo(selectedIncident.date, selectedIncident.heure) }}
          </span>
        </div>

        <!-- Table d'information -->
        <div class="incident-info-table">

          
          <div class="info-cell">
            <span class="info-label">ID</span>
            <span class="info-value">{{ selectedIncident.idIncident }}</span>
          </div>
          
          <div class="info-cell">
            <span class="info-label">Statut</span>
            <button class="resolve-button" @click="toggleIncidentStatus">
              {{ selectedIncident.status ? 'Résolu' : 'Résoudre' }}
            </button>
          </div>
          
          <div class="info-cell">
            <span class="info-label">Le</span>
            <span class="info-value">{{ formatDateTime(selectedIncident.date, selectedIncident.heure) }}</span>
          </div>
        </div>
        
        <div class="description-section">
          <h3>Description</h3>
          <p>{{ selectedIncident.detailTechnique }}</p>
        </div>
        
        <div class="remarks-section" v-if="selectedIncident.autreRemarque">
          <h3>Remarques supplémentaires</h3>
          <p>{{ selectedIncident.autreRemarque }}</p>
        </div>
        
        <div class="solution-section" v-if="selectedIncident.status && selectedIncident.solutionApportee">
          <h3>Solution apportée</h3>
          <p>{{ selectedIncident.solutionApportee }}</p>
        </div>
        
        <div class="advice-section" v-if="selectedIncident.status && selectedIncident.conseilAVenir">
          <h3>Conseil pour l'avenir</h3>
          <p>{{ selectedIncident.conseilAVenir }}</p>
        </div>

        <div class="incident-actions">
          <button @click="modifyIncident" class="modify-button">MODIFIER</button>
          <div class="nav-buttons">
            <button @click="navigateIncidents(-1)" class="nav-button">&lt;</button>
            <button @click="navigateIncidents(1)" class="nav-button">&gt;</button>
          </div>
        </div>
      </div>
      <div v-else class="incident-details-panel empty-state">
        <div class="select-incident-message">
          <p>Sélectionnez un incident pour visualiser les détails</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { fetchIncidents } from '@/services/IncidentService';

export default {
  name: 'IncidentNiv1Niv2Component',
  data() {
    return {
      incidents: [],
      selectedIncident: null,
      loading: false,
      error: null
    };
  },
  methods: {
    selectIncident(incident) {
      this.selectedIncident = incident;
    },
    formatDate(date) {
      const dateObj = new Date(date);
      return dateObj.toLocaleDateString('fr-FR');
    },
    formatDateTime(date, time) {
      const dateObj = new Date(`${date}T${time}`);
      return dateObj.toLocaleString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    },
    getTimeAgo(date, time) {
      const dateObj = new Date(`${date}T${time}`);
      const now = new Date();
      const diffMinutes = Math.floor((now.getTime() - dateObj.getTime()) / (1000 * 60));
      
      if (diffMinutes < 60) {
        return `${diffMinutes} min`;
      }
      return `${Math.floor(diffMinutes / 60)} h`;
    },
    modifyIncident() {
      // À implémenter : logique de modification
      console.log('Modifier incident:', this.selectedIncident);
    },
    toggleIncidentStatus() {
      if (this.selectedIncident) {
        this.selectedIncident.status = !this.selectedIncident.status;
      }
    },
    navigateIncidents(direction) {
      if (!this.selectedIncident) return;
      
      const currentIndex = this.incidents.findIndex(
        inc => inc.idIncident === this.selectedIncident.idIncident
      );
      const newIndex = currentIndex + direction;
      
      if (newIndex >= 0 && newIndex < this.incidents.length) {
        this.selectedIncident = this.incidents[newIndex];
      }
    },
    async loadIncidents() {
      this.loading = true;
      try {
        this.incidents = await fetchIncidents();
        if (this.incidents.length > 0) {
          this.selectedIncident = this.incidents[0];
        }
      } catch (error) {
        this.error = "Erreur lors du chargement des incidents";
        console.error(error);
      } finally {
        this.loading = false;
      }
    }
  },
  mounted() {
    this.loadIncidents();
  }
};
</script>

<style scoped>
.incidents-container {
  height: 100vh;
  display: flex;
}

.incidents-layout {
  display: flex;
  width: 100%;
  height: 100%;
}

/* Panneau de gauche : liste des incidents */
.incidents-list-panel {
  width: 35%;
  min-width: 300px;
  background-color: #f8f9fa;
  padding: 20px;
  overflow-y: auto;
  height: 100%;
}

.incidents-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.incidents-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: bold;
}

.filter-icon {
  cursor: pointer;
}

.incidents-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.incident-item {
  position: relative;
  display: flex;
  flex-direction: column;
  padding: 15px;
  background-color: #ffffff;
  border-radius: 4px;
  cursor: pointer;
  margin-bottom: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.incident-item.selected {
  border-left: 3px solid #343a40;
  background-color: #f0f0f0;
}

.incident-marker {
  position: absolute;
  left: -10px;
  top: 15px;
  width: 15px;
  height: 15px;
  border-radius: 50%;
  transform: rotate(45deg);
}

.incident-marker.niveau-1 {
  background-color: #FFD700; /* Jaune */
}

.incident-marker.niveau-2 {
  background-color: #FF8C00; /* Orange */
}

.incident-marker.niveau-3 {
  background-color: #FF0000; /* Rouge */
}

.incident-content {
  display: flex;
  flex-direction: column;
  width: 100%;
}

.incident-title {
  font-weight: bold;
  margin-bottom: 4px;
  display: block;
}

.incident-date {
  color: #888;
  font-size: 0.8rem;
  margin-bottom: 4px;
  display: block;
}

.incident-status {
  font-size: 0.8rem;
  color: #FF4D4D;
  display: block;
}

.incident-status.resolved {
  color: #48B748;
}

.incident-time {
  color: #888;
  font-size: 0.8rem;
  text-align: right;
  margin-top: 5px;
}

/* Panneau de droite : détails de l'incident */
.incident-details-panel {
  flex: 1;
  padding: 20px;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
  height: 100%;
  background-color: white;
}

.incident-details-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 30px;
}

.incident-details-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: bold;
}

.incident-timestamp {
  color: #666;
  text-align: right;
}

/* Table d'informations (Créé par, ID, Statut, Le) */
.incident-info-table {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr 1fr;
  gap: 20px;
  margin-bottom: 30px;
}

.info-cell {
  display: flex;
  flex-direction: column;
}

.info-label {
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 8px;
}

.info-value {
  font-weight: bold;
}

/* Style pour le bouton Résoudre */
.resolve-button {
  background-color: #343a40;
  color: white;
  border: none;
  border-radius: 3px;
  padding: 3px 8px;
  font-size: 0.85rem;
  cursor: pointer;
  display: inline-block;
  font-weight: normal;
}

/* Sections de description, remarques, etc. */
.description-section,
.remarks-section,
.solution-section,
.advice-section {
  margin-bottom: 25px;
}

.description-section h3,
.remarks-section h3,
.solution-section h3,
.advice-section h3 {
  margin-bottom: 10px;
  font-size: 1.1rem;
  font-weight: 600;
}

.description-section p,
.remarks-section p,
.solution-section p,
.advice-section p {
  line-height: 1.5;
  color: #333;
}

/* Actions en bas du panneau de détails */
.incident-actions {
  margin-top: auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 20px;
}

.modify-button {
  background-color: #343a40;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  text-transform: uppercase;
}

.nav-buttons {
  display: flex;
  gap: 10px;
}

.nav-button {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #343a40;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
}

.no-incidents-message {
  text-align: center;
  padding: 30px 0;
  color: #666;
  font-style: italic;
  font-size: 1.1rem;
  margin: 20px auto;
  background-color: #f5f5f5;
  border-radius: 6px;
  border: 1px dashed #ccc;
  width: 90%;
}

.list-loading-indicator {
  text-align: center;
  padding: 20px 0;
  color: #343a40;
  font-style: italic;
}

/* Message affiché lorsqu'aucun incident n'est sélectionné */
.empty-state {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100%;
  padding: 20px;
}

.select-incident-message {
  text-align: center;
  color: #666;
  font-style: italic;
}
</style>