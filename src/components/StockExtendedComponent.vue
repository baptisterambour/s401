<template>
  <GridItem class="info-container">
    <StockExtendedItemListComponent @select="handleSelect" />
    <StockExtendedItemDetailComponent :data="selectedData" />
  </GridItem>
</template>

<script>
import StockExtendedItemListComponent from "@/components/StockExtendedItemListComponent.vue";
import StockExtendedItemDetailComponent from "@/components/StockExtendedItemDetailComponent.vue";
import GridItem from "@/components/GridItem.vue";

export default {
  components: {GridItem, StockExtendedItemDetailComponent, StockExtendedItemListComponent },
  name: "StockExtendedComponent",
  data() {
    return {
      selectedData: null
    }
  },
  methods: {
    handleSelect(data) {
      this.selectedData = data // Met à jour les infos envoyées à B
    }
  }
}
</script>

<style scoped>
.info-container {
  display: flex;
  width: 100%;
  height: 100%;
  flex-direction: row;
}

.info-container > * {
  margin: 5px;
  border-radius: 25px;
}
</style>