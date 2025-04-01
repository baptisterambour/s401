<template>
  <GridItem @click="afficheDetailsIncidents">
    <div class="liste-incident">
      <h2>Incidents</h2>
      <div class="incidents-list">
        <div
            v-for="(incident, index) in listeProduit"
            :key="index"
            class="incident"
            v-show="incident.level < 3"
            :style="{
            backgroundColor: incident.resolu ? 'var(--accent-green-light)' : ''
          }"
        >
          <div class="incident-header"

          >
            <div class="etat"
                 :style="{
                backgroundColor: incident.level === 3 ? 'var(--accent-red)' : incident.level === 2 ? 'var(--accent-orange)' : 'var(--accent-yellow)',
                transform: 'rotate(45deg)'
              }"
            ></div>
            <span class="incident-name">{{ incident.nomIncident }}</span>
          </div>

          <span class="incident-status" :style="{
            color: incident.resolu ? 'var(--accent-green)' : ''
          }">{{ incident.resolu ? 'Résolu' : 'Non résolu' }}</span>
        </div>
      </div>
    </div>
  </GridItem>
</template>

<script>

// TODO: faire de 'incident' un component à part qui pourra être réutilisé dans les pompes (pour être ocnforme à la maquette)

import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem },
  data() {
    return {
      listeProduit: [
        { nomIncident: "Pompe 3", resolu: true, level: 1 },
        { nomIncident: "Caisse 2", resolu: false, level: 2 },
        { nomIncident: "Pompe 1", resolu: false, level: 3 },
        { nomIncident: "Pompe 3", resolu: true, level: 1 },
        { nomIncident: "Pompe 3", resolu: true, level: 3 },
        { nomIncident: "Pompe 3", resolu: true, level: 1 },
      ]
    };
  },
  methods: {
    afficheDetailsIncidents() {
      this.$router.push({ name: 'IncidentNiv1Niv2' });
    }
  }
};
</script>

<style>
.liste-incident {
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 0 10px;
}

.liste-incident label {
  margin-top: 10px;
  margin-left: 10px;
  font-weight: bold;
}

.liste-incident .incidents-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
  overflow-x: auto;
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
  align-items: center;
  gap: 10px;
}

.liste-incident .etat {
  width: 15px;
  height: 15px;
  border-radius: 3px;
  transform-origin: center center;
}

.liste-incident .incident-name {
  font-weight: bold;
  font-size: 14px;
}

.liste-incident .incident-status {
  font-size: 12px;
  color: var(--base-800);
  margin-top: 5px;
}
</style>