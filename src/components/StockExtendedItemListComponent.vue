<template>
  <div class="stock-extended-list-container">

    <h3>🔋Stocks</h3>
    <input type="text" id="stock-extended-search-bar" />

    <div id="stock-extended-item-container">
      <p v-if="loading" class="stock-extended-center-message">Chargement...</p>
      <p v-if="error" class="error stock-extended-center-message">{{ error }}</p>

      <div v-if="items.length > 0">
        <StockExtendedItemListContentComponent
            v-for="item in items"
            :key="item.id"
            :item="item"
            @select="sendData"
        />
      </div>
    </div>
  </div>
</template>

<script>
import StockExtendedItemListContentComponent from "@/components/StockExtendedItemListContentComponent.vue";

export default {
  name: "StockExtendedItemListComponent",
  components: {StockExtendedItemListContentComponent},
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
      let data = await response.json();
      this.items = await response.json();
      console.log(data);
    } catch (err) {
      this.error = err.message;
    } finally {
      this.loading = false;
    }
  }, methods: {
    sendData(item) {
      this.$emit("select", item) // Émet les données de l'élément sélectionné
    }
  }
}
</script>

<style scoped>
.stock-extended-list-container {
  flex: 1;
  background-color: lightblue;
  padding: 10px;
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