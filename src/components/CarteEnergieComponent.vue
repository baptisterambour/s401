<template>
  <GridItem>
    <div class="carte-energie">
      <div class="button-container">
        <button>Créer</button>
        <button>Pertes</button>
      </div>
      <div class="formulaire">
        <div class="ligne">
          <div class="champ">
            <label>Nom</label>
            <input type="text" required/>
          </div>
          <div class="champ">
            <label>Prénom</label>
            <input type="text" required/>
          </div>
        </div>

        <div class="ligne">
          <div class="champ">
            <label>Code Postal</label>
            <input type="number" min="1001" max="99138"/>
          </div>
          <div class="champ">
            <label>Ville</label>
            <input type="text" />
          </div>
          <div class="champ">
            <label>Pays</label>
            <input type="text" />
          </div>
        </div>

        <div class="ligne">
          <div class="champ">
            <label>Adresse postale</label>
            <input type="text" />
          </div>
        </div>

        <div class="ligne">
          <div class="champ">
            <label>Complément d'adresse</label>
            <input type="text" />
          </div>
        </div>

        <div class="ligne">
          <div class="champ">
            <label>Mail</label>
            <input type="email" />
          </div>
          <div class="champ">
            <label>Téléphone</label>
            <input type="number" />
          </div>
        </div>

        <div class="ligne bouton-container">
          <button>Valider</button>
        </div>
      </div>
    </div>
  </GridItem>
</template>

<script>
import GridItem from "@/components/GridItem.vue";

export default {
  components: { GridItem }
};
</script>

<style>
.carte-energie {
  display: flex;
  flex-direction: column;
  padding: 15px;
  max-width: 100%;
  box-sizing: border-box;
  height: 100%;
  justify-content: center;
}

.carte-energie .button-container {
  display: flex;
  justify-content: center;
  margin-bottom: 15px;
}

.carte-energie .button-container button {
  font-size: 20px;
  padding: 7px 20px;
  border-radius: 0px;
  border: 1px solid black;
}

.carte-energie .formulaire {
  display: flex;
  flex-direction: column;
  flex-grow: 1;
  max-height: calc(100% - 50px);
  justify-content: center;
}

.carte-energie .ligne {
  display: flex;
  flex-wrap: wrap;
  margin-bottom: 10px;
  margin-left: 5px;
  margin-right: 5px;
  width: calc(100% - 10px);
}

.carte-energie .champ {
  display: flex;
  flex-direction: column;
  flex: 1 1 30%;
  min-width: 0;
  margin-right: 5px;
  box-sizing: border-box;
}

.carte-energie .champ:last-child {
  margin-right: 0;
}

.carte-energie .champ input {
  padding: 6px;
  font-size: 12px;
  width: 100%;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

.carte-energie .ligne.bouton-container {
  display: flex;
  justify-content: center;
}

.carte-energie .ligne.bouton-container button {
  padding: 10px 15px;
  font-size: 16px;
  background-color: #2D3648;
  color: white;
  border: none;
  cursor: pointer;
  border-radius: 5px;
  width: auto;
  max-width: 250px;
  font-weight: bold;
}

.carte-energie .ligne .champ {
  flex: 1 1 30%;
  min-width: 150px;
  margin-right: 5px;
  box-sizing: border-box;
}

.carte-energie .ligne .champ:last-child {
  margin-right: 0;
}
</style>