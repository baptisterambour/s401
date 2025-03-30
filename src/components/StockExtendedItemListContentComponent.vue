<template>
  <div class="list-item" @click="handleClick">
    {{ item.name }}
  </div>
</template>

<script>
export default {
  props: {
    item: Object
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
}
.list-item:hover {
  background-color: #ddd;
}
</style>