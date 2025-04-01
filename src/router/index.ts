import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router';
import HomePage from '@/views/HomePage.vue';
import AboutPage from '@/views/AboutPage.vue';
import GridPage from '@/views/GridPage.vue';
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
    path: '/pompes',
    name: 'Pompe',
    component: PompesView,
  },
  {
    path: '/login',
    name: 'Connexion',
    component: GridPage,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
