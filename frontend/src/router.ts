import { createRouter, createWebHistory } from 'vue-router'
import HomeView from './views/HomeView.vue'
import PhotosView from './views/PhotosView.vue'
import PhotoDetailView from './views/PhotoDetailView.vue'
import NewsView from './views/NewsView.vue'
import NewsDetailView from './views/NewsDetailView.vue'
import AboutView from './views/AboutView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/photos', name: 'photos', component: PhotosView },
    { path: '/photos/:id', name: 'photo-detail', component: PhotoDetailView, props: true },
    { path: '/news', name: 'news', component: NewsView },
    { path: '/news/:id', name: 'news-detail', component: NewsDetailView, props: true },
    { path: '/about', name: 'about', component: AboutView },
    { path: '/contact', redirect: '/about' }
  ],
  scrollBehavior() {
    return { top: 0 }
  }
})

export default router
