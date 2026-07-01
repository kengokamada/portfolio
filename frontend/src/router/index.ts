import { createRouter, createWebHistory } from 'vue-router'
import TaskDashboard from '../pages/TaskDashboard.vue'
import TaskDetail from '../pages/TaskDetail.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'tasks',
      component: TaskDashboard,
    },
    {
      path: '/tasks/:id',
      name: 'task-detail',
      component: TaskDetail,
      props: (route) => ({ id: Number(route.params.id) }),
    },
  ],
})

export default router
