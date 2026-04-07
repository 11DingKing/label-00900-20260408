<template>
  <div class="dynamic-page-view">
    <div class="container">
      <div v-if="loading" class="loading">
        <div class="loading-spinner"></div>
        <span>加载中...</span>
      </div>
      <div v-else-if="error" class="error">
        <div class="error-icon">😕</div>
        <h2>页面不存在</h2>
        <p>{{ error }}</p>
        <router-link to="/" class="btn btn-primary">返回首页</router-link>
      </div>
      <div v-else-if="pageConfig">
        <DynamicPageRenderer :components="pageConfig.components || []" :pageSettings="pageConfig.pageSettings || {}" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getPageConfig } from '@/api'
import DynamicPageRenderer from '@/components/DynamicPageRenderer.vue'

const route = useRoute()
const loading = ref(true)
const error = ref(null)
const pageConfig = ref(null)
const pageName = ref('')

async function loadPageConfig() {
  const pageKey = route.params.pageKey
  if (!pageKey) {
    error.value = '页面标识不能为空'
    loading.value = false
    return
  }
  
  loading.value = true
  error.value = null
  pageConfig.value = null
  
  try {
    const res = await getPageConfig(pageKey)
    if (res.data?.config) {
      pageConfig.value = res.data.config
      pageName.value = res.data.page_name || pageKey
      document.title = `${pageName.value} - 官方网站`
    } else {
      error.value = '页面配置为空'
    }
  } catch (e) {
    error.value = '页面不存在或已被禁用'
  } finally {
    loading.value = false
  }
}

watch(() => route.params.pageKey, () => {
  loadPageConfig()
})

onMounted(() => {
  loadPageConfig()
})
</script>

<style lang="scss" scoped>
.dynamic-page-view {
  min-height: 100vh;
  padding: 100px 0 60px;
  background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}

.loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 100px 0;
  color: var(--gray-500);
  
  .loading-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid var(--gray-200);
    border-top-color: var(--primary-500);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 16px;
  }
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error {
  text-align: center;
  padding: 100px 0;
  
  .error-icon {
    font-size: 64px;
    margin-bottom: 16px;
  }
  
  h2 {
    font-size: 24px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 12px;
  }
  
  p {
    color: var(--gray-500);
    font-size: 16px;
    margin-bottom: 24px;
  }
}
</style>
