<template>
  <div class="home-page">
    <h1>Bienvenue sur la page d'accueil !</h1>
    <p>Ceci est la page principale de l'application Vue.js.</p>
    <router-link to="/about">Aller à la page À propos</router-link>
  </div>
</template>

<script lang="ts">
export default {
  name: 'HomePage',
};
</script>

<style scoped>
.home-page {
  text-align: center;
  margin-top: 50px;
}
</style>
