<template>
  <GridItem @click="afficheDetailsIncidents">
    <div class="liste-incident">
      <h2>Incidents</h2>
      <div class="incidents-list">
        <div
            v-for="incident in incidents"
            :key="incident.idIncident"
            class="incident"
            :class="{ 'resolved': incident.status }"
        >
          <div class="incident-header">
            <div class="etat"
                 :class="{
                   'niveau-3': incident.niveauIncident === 3,
                   'niveau-2': incident.niveauIncident === 2,
                   'niveau-1': incident.niveauIncident === 1
                 }"
            ></div>
            <span class="incident-name">{{ incident.intitule }}</span>
          </div>

          <span class="incident-status" :class="{ 'resolved': incident.status }">
            {{ incident.status ? 'Résolu' : 'Non résolu' }}
          </span>
        </div>

        <div v-if="incidents.length === 0 && !loading" class="no-incidents">
          Aucun incident signalé
        </div>
        <div v-if="loading" class="loading-incidents">
          Chargement des incidents...
        </div>
      </div>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";
import { fetchIncidents } from '@/services/IncidentService';

export default {
  components: { GridItem },
  data() {
    return {
      incidents: [],
      loading: false,
      error: null
    };
  },
  methods: {
    afficheDetailsIncidents() {
      this.$router.push({ name: 'IncidentNiv1Niv2' });
    },
    async loadIncidents() {
      this.loading = true;
      try {
        this.incidents = await fetchIncidents();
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

<style>
.liste-incident {
  display: flex;
  flex-direction: column;
  height: 100%;
  padding: 0 10px;
}

.liste-incident h2 {
  margin: 10px 0;
  font-size: 1.1rem;
  position: relative;
  padding-left: 4px;
}

.liste-incident h2:before {
  content: "▲";
  position: relative;
  margin-right: 5px;
  font-size: 0.8rem;
  top: -2px;
}

.liste-incident .incidents-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
  overflow-y: auto;
  max-height: calc(100% - 40px);
  padding-right: 5px;
}

.liste-incident .incidents-list::-webkit-scrollbar {
  width: 8px;
}

.liste-incident .incidents-list::-webkit-scrollbar-track {
  background-color: #f1f1f1;
  border-radius: 4px;
}

.liste-incident .incidents-list::-webkit-scrollbar-thumb {
  background-color: #ddd;
  border-radius: 4px;
}

.liste-incident .incident {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 5px;
  padding: 10px 10px 10px 10px;
  border: 1px solid #e9ecef;
  border-radius: 8px;
  background-color: #ffffff;
  margin-bottom: 8px;
}

/* Fond vert clair pour les incidents résolus */
.liste-incident .incident.resolved {
  background-color: #d4edda;
  border-color: #c3e6cb;
}

.liste-incident .incident-header {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  width: 100%;
}

.liste-incident .etat {
  width: 12px;
  height: 12px;
  border-radius: 3px;
  transform: rotate(45deg);
  flex-shrink: 0;
  margin-right: 12px;
  margin-left: 12px;
  margin-top: 3px;
}

/* Style pour les marqueurs d'incident selon leur niveau */
.liste-incident .etat.niveau-1 {
  background-color: #ffc107; /* Jaune */
}

.liste-incident .etat.niveau-2 {
  background-color: #fd7e14; /* Orange */
}

.liste-incident .etat.niveau-3 {
  background-color: #dc3545; /* Rouge */
}

.liste-incident .incident-name {
  font-weight: bold;
  font-size: 16px;
  word-break: break-word;
  white-space: normal;
  overflow-wrap: break-word;
  width: 100%;
  line-height: 1.3;
}

.liste-incident .incident-status {
  font-size: 14px;
  color: #6c757d; /* Gris */
  margin-top: 10px;
  white-space: nowrap;
  display: inline-block;
  font-weight: bold;
}

/* Couleur du statut "Résolu" */
.liste-incident .incident-status.resolved {
  color: #28a745; /* Vert */
}

.no-incidents, .loading-incidents {
  text-align: center;
  padding: 15px;
  color: var(--base-800);
  font-style: italic;
}

.liste-incident .info {
  display: flex;
  align-items: center;
  width: 100%;
}
</style>