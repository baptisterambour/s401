<template>
  <GridItem @click="afficheDetailsIncidents">
    <div class="liste-incident">
      <label>Incidents</label>
      <div class="incidents-list">
        <div
            v-for="(incident, index) in listeProduit"
            :key="index"
            class="incident"
        >
          <div class="incident-header">
            <div class="etat"
                 :style="{
                backgroundColor: incident.resolu ? '#F1C21B' : '#DA1E28',
                transform: 'rotate(45deg)'
              }"
            ></div>
            <span class="incident-name">{{ incident.nomIncident }}</span>
          </div>

          <span class="incident-status">{{ incident.resolu ? 'Résolu' : 'Non résolu' }}</span>
        </div>
      </div>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem },
  data() {
    return {
      listeProduit: [
        { nomIncident: "Pompe 3", resolu: true },
        { nomIncident: "Caisse 2", resolu: false },
        { nomIncident: "Pompe 1", resolu: false },
        { nomIncident: "Pompe 3", resolu: true },
        { nomIncident: "Pompe 3", resolu: true },
        { nomIncident: "Pompe 3", resolu: true },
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
  border: 2px solid #ddd;
  border-radius: 8px;
  background-color: white;
  margin-top: 2px;
  margin-left: 10px;
  margin-right: 10px;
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
  color: gray;
  margin-top: 5px;
}
</style>