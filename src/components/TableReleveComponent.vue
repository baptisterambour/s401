<template>
  <GridItem id="table-releve-container">
    <div id="table-releve-header-info"> <!-- TODO ne pas oublier que les informations seront fetch depuis la base de donnée en suite -->
      <div id="table-releve-premiere-ligne">
        <p><span class="table-releve-header-titre">TRANSACTION : </span></p>
        <p><span class="table-releve-header-titre">CAISSE : </span>{{}} | {{}} articles</p>
        <p><span class="table-releve-header-titre">POMPE : </span>{{}} passages</p>
      </div>
      <div id="table-releve-seconde-ligne">
        <p><span class="table-releve-header-titre">CARBURANT DÉLIVRÉ : </span>{{}}L</p>
        <p><span class="table-releve-header-titre">MONTANT TOTAL : </span>{{}}€</p>
      </div>
    </div>
    <table id="table-releve-table-container">
      <thead>
        <tr>
          <th>Type</th>
          <th>Détails transactions</th>
          <th>Total (en €)</th>
          <th>Heure</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(transaction,index) in transactions" :key="index">
          <td>{{transaction.type}}</td>
          <td>{{transaction.details}}</td>
          <td>{{transaction.total}}</td>
          <td></td>
        </tr>
      </tbody>
    </table>
  </GridItem>
</template>
<script lang="ts">
import GridItem from "@/components/GridItem.vue";

export default {
  name: "TableReleveComponent",
  components: {GridItem},
  data() {
    return {
      transactions: [
        {type:"Carburant",details:"E10| pompe 3 | 34.82 L",total:78.62,type_transaction:"CB",heure:"08:35"},
        {type:"Carburant",details:"E10| pompe 3 | 34.82 L",total:78.62,type_transaction:"CB",heure:"08:35"},
        {type:"Carburant",details:"E10| pompe 3 | 34.82 L",total:78.62,type_transaction:"CB",heure:"08:35"},
      ]
    }
  }
}
</script>

