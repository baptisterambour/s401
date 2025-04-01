import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router';
import HomePage from '@/views/HomePage.vue';
import AboutPage from '@/views/AboutPage.vue';
import ConnexionComponent from "@/components/ConnexionComponent.vue";
import GridPage from '@/views/GridPage.vue';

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
    component: ConnexionComponent,
  },{
    path: '/grid',
    name: 'Grid',
    component: GridPage,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
