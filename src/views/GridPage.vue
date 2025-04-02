<template>
  <div>
    <!-- En-tête simple avec juste le nom de l'employé à droite -->
    <div class="header">
      <div></div> <!-- Div vide pour maintenir l'alignement flex -->
      <div class="header-right">
        <span>{{ nomEmploye }}</span>
      </div>
    </div>
    
    <!-- Votre grille existante -->
    <div class="grid">
      <component
          v-for="(item, index) in currentLayout"
          :is="item.type"
          :key="index"
          v-bind="item"
          :listeProduit="listeProduit"
          @retirer-produit="retirerProduit"
          @valider-achat="ouvrirGrandeCaisse"
          @click="handleClick(item.content)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import GridItem from "@/components/GridItem.vue";
import FormComponent from "@/components/FormComponent.vue";
import CaisseComponent from "@/components/CaisseComponent.vue";
import ListePompeComponent from "@/components/ListePompeComponent.vue";
import ListeIncidentsComponent from "@/components/ListeIncidentsComponent.vue";
import CarteEnergieComponent from "@/components/CarteEnergieComponent.vue";
import StocksComponent from "@/components/StocksComponent.vue";
import StockGerantComponent from "@/components/StockGerantComponent.vue";
import ProduitGerantComponent from "@/components/ProduitGerantComponent.vue";
import EmpGerantComponent from "@/components/EmpGerantComponent.vue";
import TableReleveComponent from "@/components/TableReleveComponent.vue";
import CarteCreditEnergieComponent from "@/components/CarteCreditEnergieComponent.vue";
import ComptabiliteGerantComponent from "@/components/ComptabiliteGerantComponent.vue";
import BilanGerantComponent from "@/components/BilanGerantComponent.vue";

// Information de l'employé connecté
const nomEmploye = ref('');

onMounted(() => {
  const userData = localStorage.getItem('user');
  if (userData) {
    const user = JSON.parse(userData);
    // Afficher le prénom et le nom au lieu de l'identifiant
    if (user.prenom && user.nom) {
      nomEmploye.value = `${user.prenom} ${user.nom}`;
    } else {
      console.log(user);
      // Fallback sur l'identifiant si nom/prénom ne sont pas disponibles
      nomEmploye.value = 'aaaaa';
    }
  }
});

const layouts = {
  default: [
    { type: CaisseComponent, width: 3, height: 4, index: 1 },
    { type: ListePompeComponent, width: 3, height: 1, index: 4 },
    { type: ListeIncidentsComponent, width: 1, height: 3, index: 10 },
    { type: CarteEnergieComponent, width: 2, height: 2, index: 11 },
    { type: StocksComponent, width: 2, height: 1, index: 23 },
  ],
  expandedA: [
    { type: GridItem, width: 6, height: 2, index: 1, content: 'A' },
    { type: GridItem, width: 2, height: 2, index: 13, content: 'B' },
    { type: GridItem, width: 1, height: 1, index: 17, content: 'C' },
    { type: GridItem, width: 3, height: 1, index: 21, content: 'D' },
    { type: GridItem, width: 1, height: 1, index: 23, content: 'E' },
    { type: FormComponent, width: 3, height: 2, index: 25 },
  ],
  gerant: [
    {type: CaisseComponent, width: 3, height: 2, index:1},
    {type: ListePompeComponent, width: 3, height: 1,index: 4},
    {type: StockGerantComponent, width:2, height: 1,index:10},
    {type: EmpGerantComponent,width:1,height: 1,index:12},
    {type:TableReleveComponent,width:2,height:2,index:13},
    {type: ListeIncidentsComponent, width: 1, height: 2,index:15},
    {type:ProduitGerantComponent,width:2,height:1,index:16},
    {type:CarteCreditEnergieComponent,width:1,height:1,index:18},
    {type:ComptabiliteGerantComponent,width:2,height:1,index:22},
    {type:BilanGerantComponent,width:1,height: 1,index:24}
  ],
};

const currentLayout = ref(layouts.gerant);
const listeProduit = ref([
  { nomProduit: "Produit 1", prix: 25.25 },
  { nomProduit: "Produit 2", prix: 45.99 },
  { nomProduit: "Produit 3", prix: 10.50 }
]);

const retirerProduit = (index: number) => {
  listeProduit.value.splice(index, 1);
};

const ouvrirGrandeCaisse = () => {
  console.log("Ouverture de la grande caisse...");
  currentLayout.value = layouts.expandedA;
};

const handleClick = (content: string) => {
  if (content === 'A') {
    currentLayout.value = layouts.expandedA;
  } else {
    currentLayout.value = layouts.default;
  }
};
</script>

<style scoped>
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 20px;
  height: 40px;
}

.header-right {
  font-weight: 500;
  padding: 5px 10px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  grid-template-rows: repeat(4, 1fr);
  gap: 10px;
  padding: 0;
  flex-grow: 1;
  height: calc(95vh - 60px); /* Ajustement pour prendre en compte la hauteur de l'en-tête */
}
</style>
