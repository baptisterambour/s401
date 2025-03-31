<template>
  <GridItem id="produits-container">
    <h3>🛒Produits</h3>
    <input type="text" id="produits-search">
    <div id="produits-list-container">
      <p v-if="loading">Chargement...</p>
      <p v-if="error">{{error}}</p>
    </div>
  </GridItem>
</template>

<script lamg="ts">
import GridItem from "@/components/GridItem.vue";

export default{
  name: "ProduitGerantComponent",
  components: {GridItem},
  data() {
    return {
      items: [],
      error: null,
      loading: true,
    }
  },
  async mounted() {
    try {
      const response = await fetch("https://linserv-info-01/~pk203743/S401/fetchProduits.php"); // TODO a remplacer par le bon script
      this.items = await response.json();
      console.log(this.items);
    }catch(err) {
      this.error = err.message;
    } finally {
      this.loading = false ;
    }
  }
}
</script>

<style>
#produits-container{
  padding-left:10px;
}

#produits-search{
  width: 95%;
}
</style>