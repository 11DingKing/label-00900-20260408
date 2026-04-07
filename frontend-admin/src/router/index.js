import { createRouter, createWebHistory } from 'vue-router'
import { useUserStore } from '@/stores/user'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/views/Login.vue'),
    meta: { title: '登录' }
  },
  {
    path: '/',
    component: () => import('@/layouts/AdminLayout.vue'),
    redirect: '/dashboard',
    children: [
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('@/views/Dashboard.vue'),
        meta: { title: '控制台' }
      },
      {
        path: 'article',
        name: 'Article',
        component: () => import('@/views/article/ArticleList.vue'),
        meta: { title: '文章管理' }
      },
      {
        path: 'article/create',
        name: 'ArticleCreate',
        component: () => import('@/views/article/ArticleEdit.vue'),
        meta: { title: '创建文章' }
      },
      {
        path: 'article/edit/:id',
        name: 'ArticleEdit',
        component: () => import('@/views/article/ArticleEdit.vue'),
        meta: { title: '编辑文章' }
      },
      {
        path: 'article-category',
        name: 'ArticleCategory',
        component: () => import('@/views/article/CategoryList.vue'),
        meta: { title: '文章分类' }
      },
      {
        path: 'document',
        name: 'Document',
        component: () => import('@/views/document/DocumentList.vue'),
        meta: { title: '文档管理' }
      },
      {
        path: 'document/create',
        name: 'DocumentCreate',
        component: () => import('@/views/document/DocumentEdit.vue'),
        meta: { title: '创建文档' }
      },
      {
        path: 'document/edit/:id',
        name: 'DocumentEdit',
        component: () => import('@/views/document/DocumentEdit.vue'),
        meta: { title: '编辑文档' }
      },
      {
        path: 'document-category',
        name: 'DocumentCategory',
        component: () => import('@/views/document/CategoryList.vue'),
        meta: { title: '文档分类' }
      },
      {
        path: 'seo',
        name: 'Seo',
        component: () => import('@/views/seo/SeoList.vue'),
        meta: { title: 'SEO设置' }
      },
      {
        path: 'page-config',
        name: 'PageConfig',
        component: () => import('@/views/page/PageConfigList.vue'),
        meta: { title: '页面配置' }
      },
      {
        path: 'page-config/design/:id',
        name: 'PageDesign',
        component: () => import('@/views/page/PageDesigner.vue'),
        meta: { title: '页面设计器' }
      },
      {
        path: 'ip-blacklist',
        name: 'IpBlacklist',
        component: () => import('@/views/system/IpBlacklist.vue'),
        meta: { title: 'IP黑名单' }
      }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  document.title = to.meta.title ? `${to.meta.title} - 后台管理` : '后台管理'
  
  const userStore = useUserStore()
  
  if (to.path !== '/login' && !userStore.token) {
    next('/login')
  } else {
    next()
  }
})

export default router
