<template>
  <GridItem>
    <div class="caisse-extended">
      <div class="caisse-extended-left">
        <CaisseComponent :listeProduit="listeProduit" />
      </div>
      <div class="caisse-extended-right">
        
      </div>
      </div>
      <CaisseComponent :listeProduit="listeProduit" />
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";
import CaisseComponent from "@/components/CaisseComponent.vue";

export default {
  components: {CaisseComponent, GridItem },
  props: {
    listeProduit: Array
  },
  computed: {
    totalPrix() {
      return this.listeProduit.reduce((sum, produit) => sum + produit.prix, 0);
    },
    totalEligibleTR() {
      return this.listeProduit
          .filter(produit => produit.prix < 20)
          .reduce((sum, produit) => sum + produit.prix, 0);
    }
  }
};
</script>

<style>
.caisse-extended .valider {
  display: none;
}
</style>
