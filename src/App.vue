<template>
  <div id="app">
    <header>
      <nav>
        <router-link to="/">Accueil</router-link> |
        <router-link to="/about">À propos</router-link> |
        <router-link to="/login">Connexion</router-link>
      </nav>
    </header>

    <main>
      <router-view />
    </main>
  </div>
</template>

<script>
export default {
  name: 'App',
};
</script>

<style>
header {
  background-color: #42b983;
  padding: 10px;
  text-align: center;
}

header a {
  color: white;
  margin: 0 15px;
  text-decoration: none;
  font-weight: bold;
}

header a:hover {
  text-decoration: underline;
}

main {
  padding: 20px;
}
</style>
