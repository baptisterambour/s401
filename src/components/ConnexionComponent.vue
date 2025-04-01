<template>
  <div>
    <input type="text" v-model="identifiant" placeholder="Identifiant" />
    <input type="password" v-model="mdp" placeholder="Mot de passe" />

    <button @click="afficherLogin">Se connecter</button>
  </div>
</template>

<script lang="ts">
export default {
  name: "ConnexionComponent",
  data() {
    return {
      identifiant: "",
      mdp: "",
    };
  },
  methods: {
    afficherLogin() {
      console.log("Identifiant:", this.identifiant); // Doit afficher la valeur saisie
      console.log("Mot de passe:", this.mdp);
    }
  }
};
</script>