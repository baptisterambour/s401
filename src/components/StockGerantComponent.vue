<template>
  <GridItem class="stock-extended-list-container">
    <div >
      <h3>🔋Stocks</h3>
      <!-- TODO fait en sorte que cette vue montre seulement la liste des stocks en seuil critique -->
      <div id="stock-extended-item-container">
        <p v-if="loading" class="stock-extended-center-message">Chargement...</p>
        <p v-if="error" class="error stock-extended-center-message">{{ error }}</p>
        <StockExtendedItemListContentComponent
            v-for="item in items"
            :key="item.id"
            :item="item"
        />
      </div>
    </div>
  </GridItem>
</template>

<script lang="ts">
import GridItem from "@/components/GridItem.vue";
import StockExtendedItemListContentComponent from "@/components/StockExtendedItemListContentComponent.vue";

export default{
  name:"StockGerantComponent",
  components: {StockExtendedItemListContentComponent, GridItem},
  data() {
    return {
      items: [],
      loading: true,
      error: null,
    }
  },
  async mounted() {
    try {
      const response = await fetch("https://linserv-info-01/~pk203743/S401/fetchProduits.php");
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
.stock-extended-list-container {
  flex: 1;
  padding-left: 10px;
}

.stock-extended-center-message {
  justify-content: center;
  align-content: center;
}

#stock-extended-item-container {
  height: 100%;
}

#stock-extended-search-bar {
  width: 100%;
}

</style>