<template>
  <div class="article-detail-page">
    <div class="container">
      <div v-if="loading" class="loading">
        <div class="loading-spinner"></div>
        <span>加载中...</span>
      </div>
      <div v-else-if="!article" class="empty">
        <div class="empty-icon">📄</div>
        <p>文章不存在</p>
        <router-link to="/article" class="btn btn-primary">返回文章列表</router-link>
      </div>
      <article v-else class="article">
        <header class="article-header">
          <div class="breadcrumb">
            <router-link to="/">首页</router-link>
            <span class="sep">/</span>
            <router-link to="/article">文章</router-link>
            <span class="sep">/</span>
            <span class="current">{{ article.title }}</span>
          </div>
          <h1>{{ article.title }}</h1>
          <div class="meta">
            <span class="category" v-if="article.category">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
              </svg>
              {{ article.category.name }}
            </span>
            <span class="views">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              {{ article.view_count }} 阅读
            </span>
            <span class="date">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
              {{ formatDate(article.created_at) }}
            </span>
          </div>
        </header>
        
        <div class="article-content" v-html="article.content"></div>
        
        <footer class="article-footer">
          <div class="tags" v-if="article.keywords">
            <span class="tags-label">关键词：</span>
            <span v-for="(tag, i) in article.keywords.split(',')" :key="i" class="tag">{{ tag.trim() }}</span>
          </div>
          <div class="share">
            <span>分享文章：</span>
            <button class="share-btn" @click="copyLink">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
              </svg>
              复制链接
            </button>
          </div>
        </footer>
        
        <div class="article-nav">
          <router-link to="/article" class="nav-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            返回文章列表
          </router-link>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getArticleDetail } from '@/api'

const route = useRoute()
const loading = ref(false)
const article = ref(null)

function formatDate(date) {
  if (!date) return ''
  return date.split(' ')[0]
}

function copyLink() {
  navigator.clipboard.writeText(window.location.href)
  alert('链接已复制到剪贴板')
}

// 处理外部链接，让它们在新标签页打开
function processExternalLinks() {
  setTimeout(() => {
    const contentEl = document.querySelector('.article-content')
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

// 监听 article 变化，处理外部链接
watch(article, (newVal) => {
  if (newVal && newVal.content) {
    processExternalLinks()
  }
})

async function fetchArticle() {
  loading.value = true
  try {
    const res = await getArticleDetail(route.params.id)
    article.value = res.data
    document.title = `${res.data.title} - 官方网站`
  } catch (e) {
    article.value = null
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchArticle()
})
</script>

<style lang="scss" scoped>
.article-detail-page {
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

.empty {
  text-align: center;
  padding: 100px 0;
  
  .empty-icon {
    font-size: 64px;
    margin-bottom: 16px;
  }
  
  p {
    color: var(--gray-500);
    font-size: 18px;
    margin-bottom: 24px;
  }
}

.article {
  max-width: 800px;
  margin: 0 auto;
  background: white;
  border-radius: 20px;
  padding: 48px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
}

.article-header {
  margin-bottom: 40px;
  padding-bottom: 32px;
  border-bottom: 1px solid var(--gray-100);
  
  .breadcrumb {
    display: flex;
    align-items: center;
    font-size: 14px;
    color: var(--gray-500);
    margin-bottom: 20px;
    
    a {
      color: var(--gray-500);
      text-decoration: none;
      transition: color 0.2s;
      
      &:hover {
        color: var(--primary-600);
      }
    }
    
    .sep {
      margin: 0 10px;
      color: var(--gray-300);
    }
    
    .current {
      color: var(--gray-700);
      max-width: 300px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
  }
  
  h1 {
    font-size: 36px;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 20px;
    line-height: 1.3;
    letter-spacing: -0.02em;
  }
  
  .meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 14px;
    color: var(--gray-500);
    
    > span {
      display: flex;
      align-items: center;
      gap: 6px;
      
      svg {
        opacity: 0.7;
      }
    }
    
    .category {
      background: var(--primary-50);
      color: var(--primary-600);
      padding: 6px 14px;
      border-radius: 20px;
      font-weight: 500;
    }
  }
}

.article-content {
  font-size: 17px;
  line-height: 1.8;
  color: var(--gray-700);
  
  :deep(h2) {
    font-size: 26px;
    font-weight: 700;
    color: var(--gray-900);
    margin: 40px 0 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--primary-100);
  }
  
  :deep(h3) {
    font-size: 20px;
    font-weight: 700;
    color: var(--gray-800);
    margin: 32px 0 16px;
  }
  
  :deep(p) {
    margin: 16px 0;
  }
  
  :deep(ul), :deep(ol) {
    margin: 16px 0;
    padding-left: 24px;
    
    li {
      margin: 8px 0;
    }
  }
  
  :deep(pre) {
    background: #1e1e2e;
    border-radius: 12px;
    padding: 20px 24px;
    overflow-x: auto;
    margin: 24px 0;
    
    code {
      color: #cdd6f4;
      font-family: 'SF Mono', Monaco, Consolas, monospace;
      font-size: 14px;
      line-height: 1.6;
    }
  }
  
  :deep(code) {
    background: var(--gray-100);
    color: var(--primary-600);
    padding: 2px 8px;
    border-radius: 4px;
    font-family: 'SF Mono', Monaco, Consolas, monospace;
    font-size: 0.9em;
  }
  
  :deep(pre code) {
    background: none;
    padding: 0;
    color: inherit;
  }
  
  :deep(strong) {
    color: var(--gray-900);
    font-weight: 600;
  }
  
  :deep(table) {
    width: 100%;
    border-collapse: collapse;
    margin: 24px 0;
    
    th, td {
      border: 1px solid var(--gray-200);
      padding: 12px 16px;
      text-align: left;
    }
    
    th {
      background: var(--gray-50);
      font-weight: 600;
      color: var(--gray-700);
    }
  }
  
  :deep(blockquote) {
    border-left: 4px solid var(--primary-500);
    background: var(--gray-50);
    padding: 16px 24px;
    margin: 24px 0;
    border-radius: 0 8px 8px 0;
    
    p {
      margin: 0;
      color: var(--gray-600);
    }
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
  
  :deep(img) {
    max-width: 100%;
    border-radius: 8px;
    margin: 16px 0;
  }
}

.article-footer {
  margin-top: 48px;
  padding-top: 32px;
  border-top: 1px solid var(--gray-100);
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  flex-wrap: wrap;
  gap: 24px;
  
  .tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    
    .tags-label {
      font-size: 14px;
      color: var(--gray-500);
    }
    
    .tag {
      background: linear-gradient(135deg, var(--primary-50), #f0f4ff);
      color: var(--primary-600);
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 500;
      border: 1px solid var(--primary-100);
    }
  }
  
  .share {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    color: var(--gray-500);
    
    .share-btn {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      background: var(--gray-100);
      border: none;
      border-radius: 8px;
      color: var(--gray-700);
      font-size: 14px;
      cursor: pointer;
      transition: all 0.2s;
      
      &:hover {
        background: var(--gray-200);
      }
    }
  }
}

.article-nav {
  margin-top: 32px;
  padding-top: 24px;
  border-top: 1px solid var(--gray-100);
  
  .nav-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--gray-600);
    font-size: 15px;
    text-decoration: none;
    transition: color 0.2s;
    
    &:hover {
      color: var(--primary-600);
    }
  }
}

@media (max-width: 768px) {
  .article-detail-page {
    padding: 80px 0 40px;
  }
  
  .article {
    padding: 24px;
    border-radius: 12px;
  }
  
  .article-header h1 {
    font-size: 26px;
  }
  
  .article-content {
    font-size: 16px;
    
    :deep(h2) {
      font-size: 22px;
    }
    
    :deep(h3) {
      font-size: 18px;
    }
  }
}
</style>
