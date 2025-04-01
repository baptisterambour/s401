<template>
  <div>
    <input type="text" v-model="identifiant" placeholder="Identifiant" required/>
    <input type="password" v-model="mdp" placeholder="Mot de passe" required/>

    <button @click="afficherLogin">Se connecter</button>
  </div>
</template>

<script setup lang="ts">
import { useRouter } from "vue-router";
import { ref } from 'vue';

const identifiant = ref<string | null>(null);
const mdp = ref<string | null>(null);

const router = useRouter();

const afficherLogin = () => {
  console.log(identifiant.value + " " + mdp.value);
  if((identifiant.value !== null && mdp.value !== null) && (identifiant.value !== "" && mdp.value !== "")) {
    // TODO récupérer le type (isGerant boolean)
    const userData = {identifiant : identifiant, mdp : mdp};
    localStorage.setItem("user",userData);
    router.push("/grid");
  }


}



</script>