import { createRouter, createWebHistory } from 'vue-router'
import { Routes } from '@/shared/lib'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: Routes.home,
      name: 'home',
      component: () => import('@/pages/home/HomePage.vue'),
    },
    {
      path: Routes.services,
      name: 'services',
      component: () => import('@/pages/services/ServicersPage.vue'),
    },
    {
      path: Routes.aboutUs,
      name: 'aboutUs',
      component: () => import('@/pages/aboutUs/AboutUsPage.vue'),
    },
    {
      path: Routes.news,
      name: 'news',
      component: () => import('@/pages/news/NewsPage.vue'),
    },
    {
      path: Routes.reviews,
      name: 'reviews',
      component: () => import('@/pages/reviews/ReviewsPage.vue'),
    },
    {
      path: Routes.login,
      name: 'login',
      component: () => import('@/pages/auth/AuthPage.vue'),
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'not-found',
      redirect: Routes.home,
    },
  ],

  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    }
    return { top: 0 }
  }
})

export default router
