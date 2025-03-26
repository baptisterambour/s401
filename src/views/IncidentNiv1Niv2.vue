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
          <div 
            v-for="incident in incidents" 
            :key="incident.id" 
            class="incident-item"
            :class="{
              'incident-resolved': incident.status === 'Résolu',
              'incident-unresolved': incident.status === 'Non résolu',
              'selected': selectedIncident && selectedIncident.id === incident.id
            }"
            @click="selectIncident(incident)"
          >
            <div class="incident-status-icon">
              <div 
                class="status-dot" 
                :class="{
                  'resolved': incident.status === 'Résolu',
                  'unresolved': incident.status === 'Non résolu'
                }"
              ></div>
            </div>
            <div class="incident-details">
              <span class="incident-name">{{ incident.name }}</span>
              <span class="incident-time">{{ incident.time }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Panneau de droite : Détails de l'incident -->
      <div v-if="selectedIncident" class="incident-details-panel">
        <div class="incident-details-header">
          <h2>{{ selectedIncident.name }}</h2>
          <span class="incident-timestamp">Signalé il y a 5 min</span>
        </div>

        <div class="incident-details-content">
          <div class="detail-row">
            <span class="detail-label">Créé par</span>
            <span class="detail-value">{{ selectedIncident.createdBy }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">ID</span>
            <span class="detail-value">{{ selectedIncident.id }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Statut</span>
            <span class="detail-value">
              <span 
                :class="{
                  'status-resolved': selectedIncident.status === 'Résolu',
                  'status-unresolved': selectedIncident.status === 'Non résolu'
                }"
              >
                {{ selectedIncident.status }}
              </span>
            </span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Le</span>
            <span class="detail-value">{{ selectedIncident.date }}</span>
          </div>

          <div class="description-section">
            <h3>Description</h3>
            <p>{{ selectedIncident.description }}</p>
          </div>
        </div>

        <div class="incident-actions">
          <button @click="modifyIncident" class="modify-button">MODIFIER</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'IncidentNiv1Niv2Component',
  data() {
    return {
      incidents: [
        { 
          id: 354, 
          name: 'Pompe 3', 
          status: 'Résolu', 
          time: 'Il y a 5 min', 
          createdBy: 'Jean Jean', 
          date: '12/02/2025 à 13:21', 
          description: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer eu magna finibus, sollicitudin massa a, elementum neque. Quisque odio arcu, rhoncus in orci quis, ultricies condimentum felis. Curabitur fermentum in augue elementum efficitur.' 
        },
        { 
          id: 2, 
          name: 'Caisse 2', 
          status: 'Non résolu', 
          time: '11:32', 
          createdBy: 'Jean Jean', 
          date: '12/02/2025 à 13:21', 
          description: 'Description de l\'incident.' 
        },
        { 
          id: 3, 
          name: 'Monique', 
          status: 'Résolu', 
          time: '08:44', 
          createdBy: 'Jean Jean', 
          date: '12/02/2025 à 13:21', 
          description: 'Description de l\'incident.' 
        },
      ],
      selectedIncident: null,
    };
  },
  methods: {
    selectIncident(incident) {
      this.selectedIncident = incident;
    },
    modifyIncident() {
      // Logique pour modifier l'incident
      console.log('Modifier incident:', this.selectedIncident);
    },
  },
  mounted() {
    // Sélectionner le premier incident par défaut
    if (this.incidents.length > 0) {
      this.selectedIncident = this.incidents[0];
    }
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
}

.incidents-list-panel {
  width: 30%;
  background-color: #f4f4f4;
  border-right: 1px solid #e0e0e0;
  padding: 20px;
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
  display: flex;
  align-items: center;
  padding: 15px;
  background-color: white;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s;
}

.incident-item.selected {
  background-color: #e6f2ff;
  border-left: 4px solid #0066cc;
}

.incident-resolved {
  background-color: #e6f2e6;
}

.incident-unresolved {
  background-color: #fff0e6;
}

.incident-status-icon {
  margin-right: 15px;
}

.status-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
}

.status-dot.resolved {
  background-color: #48b748;
}

.status-dot.unresolved {
  background-color: #ff4d4d;
}

.incident-details {
  display: flex;
  flex-direction: column;
}

.incident-name {
  font-weight: bold;
}

.incident-time {
  color: #888;
  font-size: 0.8rem;
}

.incident-details-panel {
  width: 70%;
  padding: 30px;
  display: flex;
  flex-direction: column;
}

.incident-details-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.incident-details-content {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  border-bottom: 1px solid #e0e0e0;
  padding-bottom: 10px;
}

.detail-label {
  color: #666;
}

.detail-value {
  font-weight: bold;
}

.status-resolved {
  color: #48b748;
}

.status-unresolved {
  color: #ff4d4d;
}

.description-section {
  margin-top: 20px;
}

.description-section h3 {
  margin-bottom: 10px;
}

.incident-actions {
  margin-top: auto;
  display: flex;
  justify-content: flex-end;
}

.modify-button {
  background-color: #0066cc;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
}
</style>