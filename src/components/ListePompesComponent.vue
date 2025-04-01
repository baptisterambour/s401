<template>
  <div class="liste-pompes-container">
    <div class="pompes-grid">
      <PompeComponent 
        v-for="pompe in pompes" 
        :key="pompe.id" 
        :pompeId="pompe.id"
        :width="1"
        :height="1"
        :index="pompe.id"
        @open-modal="openModal"
      />
    </div>
    
    <!-- Modal de confirmation pour arrêter/rembourser -->
    <div v-if="showModal" class="modal-overlay">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Êtes-vous sûr ?</h3>
        </div>
        <div class="modal-body">
          <p>La pompe était encore en utilisation. Il reste {{ modalData.carburantRestant }} de carburant utilisable.</p>
          <p>Voulez-vous annuler l'arrêt, ou arrêter la pompe et rendre la monnaie ?</p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" @click="closeModal">Annuler</button>
          <button class="btn btn-primary" @click="rembourserEspece">Rembourser en espèce</button>
          <button class="btn btn-primary" @click="rembourserCredit">Rembourser en crédit énergie</button>
          <button class="btn btn-primary" @click="rembourserCB">Rembourser en CB</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue';
import PompeComponent from './PompeComponent.vue';

// Définir l'interface pour les pompes
interface Pompe {
  id: number;
}

// Définir l'interface pour les données de la modal
interface ModalData {
  pompeId: number | null;
  carburantRestant: string;
}

export default defineComponent({
  components: {
    PompeComponent
  },
  setup() {
    const pompes = ref<Pompe[]>([]);
    const showModal = ref(false);
    const modalData = ref<ModalData>({
      pompeId: null,
      carburantRestant: '12.36€'
    });

    // Fonction pour récupérer la liste des pompes depuis la BD
    const fetchPompes = async () => {
      try {
        // Code commenté pour la future implémentation avec la BD
        /*
        const response = await fetch('https://linserv-info-01/~pk203743/S401/fetchPompes.php');
        const data = await response.json();
        pompes.value = data.map(pompe => ({
          id: pompe.id,
          // autres propriétés nécessaires
        }));
        */
        
        // Simulation de données pour l'affichage
        pompes.value = [
          { id: 1 },
          { id: 2 },
          { id: 3 },
          { id: 4 },
          { id: 5 }
        ];
      } catch (error) {
        console.error("Erreur lors de la récupération des pompes", error);
      }
    };

    const openModal = (pompeId: number, carburantRestant: string) => {
      modalData.value = {
        pompeId,
        carburantRestant
      };
      showModal.value = true;
    };

    const closeModal = () => {
      showModal.value = false;
    };

    const rembourserEspece = async () => {
      try {
        // Code commenté pour la future implémentation avec la BD
        /*
        await fetch('https://linserv-info-01/~pk203743/S401/rembourserPompe.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            pompeId: modalData.value.pompeId,
            methode: 'espece'
          }),
        });
        */
        console.log('Remboursement en espèce effectué');
        closeModal();
      } catch (error) {
        console.error("Erreur lors du remboursement", error);
      }
    };

    const rembourserCredit = async () => {
      try {
        // Code commenté pour la future implémentation avec la BD
        /*
        await fetch('https://linserv-info-01/~pk203743/S401/rembourserPompe.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            pompeId: modalData.value.pompeId,
            methode: 'credit'
          }),
        });
        */
        console.log('Remboursement en crédit énergie effectué');
        closeModal();
      } catch (error) {
        console.error("Erreur lors du remboursement", error);
      }
    };

    const rembourserCB = async () => {
      try {
        // Code commenté pour la future implémentation avec la BD
        /*
        await fetch('https://linserv-info-01/~pk203743/S401/rembourserPompe.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            pompeId: modalData.value.pompeId,
            methode: 'cb'
          }),
        });
        */
        console.log('Remboursement en CB effectué');
        closeModal();
      } catch (error) {
        console.error("Erreur lors du remboursement", error);
      }
    };

    onMounted(() => {
      fetchPompes();
    });

    return {
      pompes,
      showModal,
      modalData,
      openModal,
      closeModal,
      rembourserEspece,
      rembourserCredit,
      rembourserCB
    };
  }
});
</script>

<style scoped>
.liste-pompes-container {
  width: 100%;
  padding: 20px;
}

.pompes-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
  margin: 0 auto;
  max-width: 1600px;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background-color: white;
  border-radius: 8px;
  width: 500px;
  max-width: 90%;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.modal-header {
  padding: 15px;
  border-bottom: 1px solid #dee2e6;
  background-color: #f8f9fa;
  border-top-left-radius: 8px;
  border-top-right-radius: 8px;
}

.modal-body {
  padding: 20px;
}

.modal-footer {
  padding: 15px;
  border-top: 1px solid #dee2e6;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  margin: 5px;
}

.btn-primary {
  background-color: #e74c3c;
  color: white;
}

.btn-secondary {
  background-color: #7f8c8d;
  color: white;
}
</style> 