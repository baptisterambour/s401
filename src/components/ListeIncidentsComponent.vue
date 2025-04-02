<template>
  <GridItem @click="afficheDetailsIncidents">
    <div class="liste-incident">
      <h2>Incidents</h2>
      <div class="incidents-list">
        <div
            v-for="incident in incidents"
            :key="incident.idIncident"
            class="incident"
            :style="{
            backgroundColor: incident.status ? 'var(--accent-green-light)' : ''
          }"
        >
          <div class="incident-header">
            <div class="etat"
                 :style="{
                backgroundColor: incident.niveauIncident === 3 ? 'var(--accent-red)' : incident.niveauIncident === 2 ? 'var(--accent-orange)' : 'var(--accent-yellow)',
                transform: 'rotate(45deg)'
              }"
            ></div>
            <span class="incident-name">{{ incident.intitule }}</span>
          </div>

          <span class="incident-status" :style="{
            color: incident.status ? 'var(--accent-green)' : ''
          }">{{ incident.status ? 'Résolu' : 'Non résolu' }}</span>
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
  padding: 10px;
  border: 2px solid var(--base-400);
  border-radius: 8px;
  background-color: var(--primary-color);
}

.liste-incident .incident-header {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  width: 100%;
}

.liste-incident .etat {
  width: 15px;
  height: 15px;
  border-radius: 3px;
  transform-origin: center center;
  flex-shrink: 0;
  margin-top: 3px;
}

.liste-incident .incident-name {
  font-weight: bold;
  font-size: 14px;
  word-break: break-word;
  white-space: normal;
  overflow-wrap: break-word;
  width: 100%;
  line-height: 1.3;
}

.liste-incident .incident-status {
  font-size: 12px;
  color: var(--base-800);
  margin-top: 10px;
  white-space: nowrap;
  display: inline-block;
}

.no-incidents, .loading-incidents {
  text-align: center;
  padding: 15px;
  color: var(--base-800);
  font-style: italic;
}
</style>