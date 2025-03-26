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
  background-color: var(--primary-color);
  border-bottom: 1px solid var(--base-900);
  padding: 10px;
  text-align: center;
}

header a {
  margin: 0 15px;
  text-decoration: none;
  font-weight: bold;
}

header a:hover {
  text-decoration: underline;
}
</style>
