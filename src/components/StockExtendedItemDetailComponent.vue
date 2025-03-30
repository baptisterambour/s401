<template>
  <div id="stock-extended-detail-parent-container">
    <div v-if="data">
      <p v-if="data">Sélectionné : {{ data.name }}</p>
      <div id="stock-extended-detail-container">

        <div id="stock-extended-detail-horizontal-info-container">
          <div id="stock-extended-detail-unity">
            <p>Stock</p>
            <p>{{data.stocks }}</p>
          </div>
          <div id="stock-extended-detail-price">
            <p>Prix de vente</p>
            <p>{{ data.prix_vente}}</p>
          </div>
          <div id="stock-extended-detail-price-buy">
            <p>Prix achat</p>
            <p>{{data.prix_achat}}</p>
          </div>
        </div>

        <div id="stock-extended-detail-description">
          <h3>Description</h3>
          <p>{{data.description}}</p>
        </div>

      </div>
    </div>
    <p v-else>Cliquer sur un élément de la liste de gauche</p>
  </div>
</template>

<script>
export default {
  name: "StockExtendedItemDetailComponent",
  props: {
    data: Object
  }
}
</script>

<style scoped>
#stock-extended-detail-parent-container {
  flex: 1;
  background-color: lightcoral;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}

#stock-extended-detail-horizontal-info-container {
  display: flex;
  flex-direction: row;

}
</style>
