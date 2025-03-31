<template>
  <div class="list-item" @click="handleClick">
    <span class="stock-indicator" :class="stockColor"></span>
    {{ item.name }} (Stock: {{ item.stock}}
    {{ item.nameProduit }} (Stock: {{ item.qteEnStock}}
  </div>
</template>

<script>
export default {
  props: {
    item: Object
  },
  computed: {
    stockColor() {
      if(this.item.stock >= 10) return "green"; // a voir pour plutot utiliser un seuil defini
      if(this.item.stock >= 5) return "yellow";
      if(this.item.qteEnStock >= 10) return "green"; // a voir pour plutot utiliser un seuil defini
      if(this.item.qteEnStock >= 5) return "yellow";
      return "red";
    }
  },
  methods: {
    handleClick() {
      this.$emit("select", this.item) // Envoie l'élément sélectionné à AComponent
    }
  }
}
</script>

<style scoped>
.list-item {
  background-color: white;
  padding: 10px;
  margin-bottom: 5px;
  cursor: pointer;
  border-radius: 5px;
  transition: background 0.3s;
  display: flex;
  align-items: center;
  gap: 10px;
}
.list-item:hover {
  background-color: #ddd;
}

.stock-indicator {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  display: inline-block;
}

/* Couleurs dynamiques */
.green {
  background-color: green;
}
.yellow {
  background-color: yellow;
}
.red {
  background-color: red;
}
</style>
