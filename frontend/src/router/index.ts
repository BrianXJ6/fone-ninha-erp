import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    redirect: '/produtos',
  },
  {
    path: '/produtos',
    name: 'products',
    component: () => import('@/views/ProductsView.vue'),
    meta: { title: 'Produtos' },
  },
  {
    path: '/compras',
    name: 'purchases',
    component: () => import('@/views/PurchasesView.vue'),
    meta: { title: 'Compras' },
  },
  {
    path: '/vendas',
    name: 'sales',
    component: () => import('@/views/SalesView.vue'),
    meta: { title: 'Vendas' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.afterEach((to) => {
  const title = to.meta.title as string | undefined
  document.title = title ? `${title} — ERP Estoque` : 'ERP Estoque'
})

export default router
