<template>
  <div class="document-list-page">
    <div class="container">
      <div class="page-header">
        <h1>开发文档</h1>
      </div>
      
      <div class="content-wrapper">
        <aside class="sidebar">
          <div class="category-list">
            <h3>文档分类</h3>
            <ul>
              <li
                v-for="cat in categories"
                :key="cat.id"
                :class="{ active: currentCategory === cat.id }"
              >
                <a href="#" @click.prevent="selectCategory(cat.id)">{{ cat.name }}</a>
              </li>
            </ul>
          </div>
          
          <div class="doc-tree" v-if="docTree.length > 0">
            <h3>文档目录</h3>
            <ul>
              <li v-for="doc in docTree" :key="doc.id" :class="{ active: currentDocId === doc.id }">
                <a href="#" @click.prevent="selectDocument(doc.id)">{{ doc.title }}</a>
                <ul v-if="doc.children && doc.children.length > 0">
                  <li v-for="child in doc.children" :key="child.id" :class="{ active: currentDocId === child.id }">
                    <a href="#" @click.prevent="selectDocument(child.id)">{{ child.title }}</a>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </aside>
        
        <main class="main-content">
          <div v-if="loading" class="loading">加载中...</div>
          <div v-else-if="docTree.length === 0" class="empty">请选择文档分类</div>
          <div v-else-if="docLoading" class="loading">文档加载中...</div>
          <div v-else-if="currentDoc" class="doc-detail">
            <div class="doc-header">
              <h2>{{ currentDoc.title }}</h2>
              <div class="doc-meta">
                <span class="category">{{ currentDoc.category?.name }}</span>
                <span class="date">更新于 {{ formatDate(currentDoc.updated_at) }}</span>
              </div>
            </div>
            <!-- 附件下载 -->
            <div v-if="currentDoc.attachment" class="doc-attachment">
              <div class="attachment-icon">📎</div>
              <div class="attachment-info">
                <span class="attachment-label">附件文档：</span>
                <a :href="'/api' + currentDoc.attachment" target="_blank" download class="attachment-link">
                  {{ currentDoc.attachment_name || '下载文档' }}
                </a>
              </div>
            </div>
            <div class="doc-content" v-html="currentDoc.content"></div>
          </div>
          <div v-else class="doc-intro">
            <h2>{{ currentCategoryName }}</h2>
            <p>请从左侧目录选择要查看的文档</p>
          </div>
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getDocumentTree, getDocumentCategories, getDocumentDetail } from '@/api'

const route = useRoute()
const loading = ref(false)
const docLoading = ref(false)
const categories = ref([])
const docTree = ref([])
const currentCategory = ref(null)
const currentDocId = ref(null)
const currentDoc = ref(null)

const currentCategoryName = computed(() => {
  const cat = categories.value.find(c => c.id === currentCategory.value)
  return cat ? cat.name : ''
})

const formatDate = (d) => d ? d.split(' ')[0] : ''

// 处理外部链接，让它们在新标签页打开
function processExternalLinks() {
  setTimeout(() => {
    const contentEl = document.querySelector('.doc-content')
    if (!contentEl) return
    
    const links = contentEl.querySelectorAll('a')
    links.forEach(link => {
      let href = link.getAttribute('href')
      if (!href || href.startsWith('/') || href.startsWith('#')) return
      
      // 如果链接没有协议前缀，自动添加 https://
      if (!href.startsWith('http://') && !href.startsWith('https://') && !href.startsWith('mailto:')) {
        href = 'https://' + href
        link.setAttribute('href', href)
      }
      
      // 外部链接在新标签页打开
      link.setAttribute('target', '_blank')
      link.setAttribute('rel', 'noopener noreferrer')
    })
  }, 100)
}

// 监听文档变化，处理外部链接
watch(currentDoc, (newVal) => {
  if (newVal && newVal.content) {
    processExternalLinks()
  }
})

async function fetchCategories() {
  const res = await getDocumentCategories()
  categories.value = res.data
  if (categories.value.length > 0 && !currentCategory.value) {
    currentCategory.value = categories.value[0].id
    fetchDocTree()
  }
}

async function fetchDocTree() {
  if (!currentCategory.value) return
  loading.value = true
  currentDoc.value = null
  currentDocId.value = null
  try {
    const res = await getDocumentTree(currentCategory.value)
    docTree.value = res.data
    // 自动选择第一个文档
    if (docTree.value.length > 0) {
      selectDocument(docTree.value[0].id)
    }
  } finally {
    loading.value = false
  }
}

async function selectDocument(id) {
  currentDocId.value = id
  docLoading.value = true
  try {
    const res = await getDocumentDetail(id)
    currentDoc.value = res.data
  } catch (e) {
    currentDoc.value = null
  } finally {
    docLoading.value = false
  }
}

function selectCategory(id) {
  currentCategory.value = id
  fetchDocTree()
}

watch(() => route.query.category, (val) => {
  if (val) {
    currentCategory.value = Number(val)
    fetchDocTree()
  }
})

onMounted(() => {
  if (route.query.category) {
    currentCategory.value = Number(route.query.category)
  }
  fetchCategories()
})
</script>

<style lang="scss" scoped>
.document-list-page { padding: 40px 0; min-height: calc(100vh - 80px); background: var(--gray-50); }
.page-header { margin-bottom: 32px; h1 { font-size: 32px; color: #303133; font-weight: 700; } }
.content-wrapper { display: flex; gap: 32px; }
.sidebar { width: 280px; flex-shrink: 0;
  .category-list, .doc-tree { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 16px;
    h3 { font-size: 16px; margin-bottom: 16px; color: #303133; font-weight: 600; }
    ul { list-style: none; li { margin-bottom: 4px;
      a { display: block; padding: 10px 14px; color: #606266; text-decoration: none; border-radius: 8px; transition: all 0.2s; font-size: 14px;
        &:hover { background: #f5f7fa; color: var(--primary-600); }
      }
      &.active > a { background: var(--primary-50); color: var(--primary-600); font-weight: 500; }
      ul { margin-left: 16px; margin-top: 4px; border-left: 2px solid var(--gray-100); padding-left: 8px; }
    } }
  }
}
.main-content { flex: 1; min-width: 0; }
.loading, .empty { text-align: center; padding: 60px 0; color: #909399; background: #fff; border-radius: 12px; }
.doc-intro { background: #fff; border-radius: 12px; padding: 60px 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); text-align: center;
  h2 { font-size: 24px; margin-bottom: 16px; color: #303133; }
  p { color: #909399; }
}
.doc-detail { background: #fff; border-radius: 12px; padding: 32px 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  .doc-header { margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--gray-100);
    h2 { font-size: 28px; color: #303133; margin-bottom: 12px; font-weight: 700; line-height: 1.4; }
    .doc-meta { display: flex; gap: 16px; font-size: 13px; color: #909399;
      .category { background: var(--primary-50); color: var(--primary-600); padding: 4px 12px; border-radius: 20px; font-weight: 500; }
    }
  }
  .doc-attachment {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
    border: 1px solid #bae6fd;
    border-radius: 12px;
    margin-bottom: 24px;
    
    .attachment-icon { font-size: 24px; }
    .attachment-info {
      display: flex;
      align-items: center;
      gap: 8px;
      
      .attachment-label { color: #64748b; font-size: 14px; }
      .attachment-link {
        color: #0284c7;
        font-weight: 600;
        text-decoration: none;
        
        &:hover { text-decoration: underline; }
      }
    }
  }
  .doc-content {
    line-height: 1.8;
    color: #303133;
    font-size: 15px;
    
    :deep(h1), :deep(h2), :deep(h3), :deep(h4) { margin: 24px 0 12px; font-weight: 600; color: #303133; }
    :deep(h1) { font-size: 24px; }
    :deep(h2) { font-size: 20px; }
    :deep(h3) { font-size: 18px; }
    :deep(p) { margin: 12px 0; }
    :deep(code) { background: #f5f7fa; padding: 2px 6px; border-radius: 4px; font-size: 14px; color: #c7254e; }
    :deep(pre) { background: #1e1e1e; padding: 16px; border-radius: 8px; overflow-x: auto; margin: 16px 0;
      code { background: transparent; color: #d4d4d4; padding: 0; }
    }
    :deep(ul), :deep(ol) { margin: 12px 0; padding-left: 24px; }
    :deep(li) { margin: 6px 0; }
    :deep(blockquote) { border-left: 4px solid var(--primary-500); padding-left: 16px; margin: 16px 0; color: #606266; background: #f9fafb; padding: 12px 16px; border-radius: 0 8px 8px 0; }
    :deep(table) { width: 100%; border-collapse: collapse; margin: 16px 0;
      th, td { border: 1px solid #e5e7eb; padding: 10px 14px; text-align: left; }
      th { background: #f9fafb; font-weight: 600; }
    }
    :deep(a) { 
      color: var(--primary-600); 
      text-decoration: none; 
      border-bottom: 1px solid transparent;
      transition: all 0.2s;
      
      &:hover { 
        color: var(--primary-700);
        border-bottom-color: var(--primary-600);
      }
      
      // 外部链接标识
      &[target="_blank"]::after {
        content: " ↗";
        font-size: 0.8em;
        opacity: 0.7;
      }
    }
    :deep(img) { max-width: 100%; border-radius: 8px; margin: 16px 0; }
  }
}

@media (max-width: 900px) {
  .content-wrapper { flex-direction: column; }
  .sidebar { width: 100%; }
}
</style>
