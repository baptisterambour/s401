<template>
  <div class="b-component">
    <p v-if="data">Sélectionné : {{ data.name }}</p>
    <p v-if="data">{{ data.details }}</p>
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
.b-component {
  flex: 1;
  background-color: lightcoral;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}
</style>
