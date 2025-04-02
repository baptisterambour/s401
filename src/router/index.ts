import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router';
import HomePage from '@/views/HomePage.vue';
import AboutPage from '@/views/AboutPage.vue';
import GridPage from '@/views/GridPage.vue';
import IncidentNiv1Niv2 from '@/views/IncidentNiv1Niv2.vue'; 
import PompesView from "@/views/PompesView.vue";


const routes: Array<RouteRecordRaw> = [
  {
    path: '/',
    name: 'Home',
    component: HomePage,
  },
  {
    path: '/about',
    name: 'About',
    component: AboutPage,
  },
  {
    path: '/login',
    name: 'Connexion',
    component: GridPage,
  },
  {
    path: '/pompes',
    name: 'Pompe',
    component: PompesView,
  },

  {
    path: '/incidentniv1niv2',
    name: 'IncidentNiv1Niv2',
    component: IncidentNiv1Niv2,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
