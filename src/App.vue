<template>
  <div id="app">
    <header>
      <nav class="navigation-bar">
        <router-link to="/">Accueil</router-link> |
        <router-link to="/about">À propos</router-link> |
        <router-link to="/login">Connexion</router-link>
        <button @click="toggleStoreStatus" class="open-station-button">
          <span :class="{'circle-open': isStationOpen, 'circle-closed': !isStationOpen}"></span>
          {{ isStationOpen ? 'Magasin ouvert' : 'Magasin fermé' }}
        </button>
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
  //Pour le bouton ouverture de la station
  data() {
    return {
      isStationOpen: false,
    };
  },
  methods: {
    toggleStoreStatus() {
      this.isStationOpen = !this.isStationOpen; 
      
      // Appel à l'API pour mettre à jour le statut des pompes
      fetch('https://linserv-info-01/~rl303414/S401/updatePompesStatus.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          etat: this.isStationOpen ? 1 : 0
        }),
      })
      .then(response => response.json())
      .then(data => {
        console.log('Réponse du serveur:', data);
      })
      .catch(error => {
        console.error('Erreur lors de la mise à jour des pompes:', error);
      });
    }
  }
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

main {
  padding: 20px;
}

/**Bouton ouverture de la station */
/**pour gérer la disposition de la barre de navigation et sa couleur*/
.navigation-bar {
  display: flex;
  justify-content:center;
  align-items: center; 
}

.open-station-button {
  background-color: white;
  color: black;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  cursor: pointer;
  display: flex;
  align-items: center;
}

.circle-open {
  background-color: green;
}

.circle-closed {
  background-color: red;
}

span {
  width: 20px;
  height: 20px; 
  border-radius: 50%;
  margin-right: 8px; 
}
</style>
