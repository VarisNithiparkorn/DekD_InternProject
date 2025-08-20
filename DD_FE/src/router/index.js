import App from '@/App.vue'
import BookList from '@/components/BookList.vue'
import BookDetail from '@/components/BookDetail.vue'
import { createRouter, createWebHistory } from 'vue-router'


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/booklist',
      name: 'BookList',
      component: BookList,
    },
     {
      path: '/bookdetail/:id',
      name: 'BookDetail',
      component: BookDetail,
    },
    {
      path: '/reading',
      name: 'Reading',
      component: BookList,
    },
  ],
})

export default router
