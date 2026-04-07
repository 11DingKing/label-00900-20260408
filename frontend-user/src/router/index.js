import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: () => import('@/views/Home.vue'),
    meta: { title: '首页' }
  },
  {
    path: '/article',
    name: 'ArticleList',
    component: () => import('@/views/ArticleList.vue'),
    meta: { title: '文章' }
  },
  {
    path: '/article/:id',
    name: 'ArticleDetail',
    component: () => import('@/views/ArticleDetail.vue'),
    meta: { title: '文章详情' }
  },
  {
    path: '/document',
    name: 'DocumentList',
    component: () => import('@/views/DocumentList.vue'),
    meta: { title: '文档' }
  },
  {
    path: '/document/:id',
    name: 'DocumentDetail',
    component: () => import('@/views/DocumentDetail.vue'),
    meta: { title: '文档详情' }
  },
  {
    path: '/about',
    name: 'About',
    component: () => import('@/views/About.vue'),
    meta: { title: '关于我们' }
  },
  {
    path: '/contact',
    name: 'Contact',
    component: () => import('@/views/Contact.vue'),
    meta: { title: '联系我们' }
  },
  {
    path: '/privacy',
    name: 'Privacy',
    component: () => import('@/views/Privacy.vue'),
    meta: { title: '隐私政策' }
  },
  {
    path: '/page/:pageKey',
    name: 'DynamicPage',
    component: () => import('@/views/DynamicPage.vue'),
    meta: { title: '页面' }
  },
  // 兼容直接使用 pageKey 作为路径（放在最后作为通配）
  {
    path: '/:pageKey',
    name: 'DynamicPageDirect',
    component: () => import('@/views/DynamicPage.vue'),
    meta: { title: '页面' }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  document.title = to.meta.title ? `${to.meta.title} - 官方网站` : '官方网站'
  next()
})

export default router
