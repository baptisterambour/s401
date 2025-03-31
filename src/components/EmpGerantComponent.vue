<template>
  <GridItem id="emp-container">
    <h3>👤Employés</h3>
    <div id="emp-list-container" v-for="(emp,index) in Employes" :key="index">
      <div class="emp-item">
        <img>
        <p>{{emp.nom + emp.prenom}}</p>

      </div>
    </div>
  </GridItem>
</template>

<script lang="ts">

import GridItem from "@/components/GridItem.vue";
  export default {
    name: "EmpGerantComponent",
    components: {GridItem},
    props: {
      Employes: Array,
    },
    data() {
      return {}
    },
    async mounted() {

    }
  }
</script>

<style>
#emp-container{
  padding-left:5px;
}
</style>