<template>
  <div class="document-detail-page">
    <div class="container">
      <div v-if="loading" class="loading">加载中...</div>
      <div v-else-if="!document" class="empty">文档不存在</div>
      <article v-else class="document">
        <header class="document-header">
          <div class="breadcrumb">
            <router-link to="/">首页</router-link>
            <span>/</span>
            <router-link to="/document">文档</router-link>
            <span>/</span>
            <span>{{ document.title }}</span>
          </div>
          <h1>{{ document.title }}</h1>
          <div class="meta">
            <span class="category">{{ document.category?.name }}</span>
            <span class="date">更新于 {{ document.updated_at }}</span>
          </div>
        </header>
        <div class="document-content" v-html="document.content"></div>
      </article>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getDocumentDetail } from '@/api'

const route = useRoute()
const loading = ref(false)
const document = ref(null)

async function fetchDocument() {
  loading.value = true
  try {
    const res = await getDocumentDetail(route.params.id)
    document.value = res.data
    window.document.title = `${res.data.title} - 官方网站`
  } catch (e) {
    document.value = null
  } finally {
    loading.value = false
  }
}

watch(() => route.params.id, () => { fetchDocument() })
onMounted(() => { fetchDocument() })
</script>

<style lang="scss" scoped>
.document-detail-page { padding: 40px 0; }
.loading, .empty { text-align: center; padding: 60px 0; color: #909399; }
.document { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
.document-header { margin-bottom: 32px; padding-bottom: 24px; border-bottom: 1px solid #ebeef5;
  .breadcrumb { font-size: 14px; color: #909399; margin-bottom: 16px; a { color: #909399; text-decoration: none; &:hover { color: #409EFF; } } span { margin: 0 8px; } }
  h1 { font-size: 32px; color: #303133; margin-bottom: 16px; line-height: 1.4; }
  .meta { display: flex; gap: 16px; font-size: 14px; color: #909399; .category { background: #f5f7fa; padding: 2px 8px; border-radius: 4px; } }
}
</style>
