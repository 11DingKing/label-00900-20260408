<template>
  <div class="article-list-page">
    <div class="page-hero">
      <div class="container">
        <h1>文章中心</h1>
        <p>探索最新的技术文章和行业资讯</p>
      </div>
    </div>
    
    <div class="container">
      <div class="content-wrapper">
        <aside class="sidebar">
          <div class="category-card">
            <h3>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
              </svg>
              文章分类
            </h3>
            <ul>
              <li :class="{ active: !currentCategory }">
                <a href="#" @click.prevent="selectCategory(null)">
                  <span class="name">全部文章</span>
                </a>
              </li>
              <li v-for="cat in categories" :key="cat.id" :class="{ active: currentCategory === cat.id }">
                <a href="#" @click.prevent="selectCategory(cat.id)">
                  <span class="name">{{ cat.name }}</span>
                </a>
              </li>
            </ul>
          </div>
        </aside>
        
        <main class="main-content">
          <div v-if="loading" class="loading">
            <div class="loading-spinner"></div>
            <span>加载中...</span>
          </div>
          <div v-else-if="articles.length === 0" class="empty">
            <div class="empty-icon">📝</div>
            <p>暂无文章</p>
          </div>
          <div v-else class="article-list">
            <article v-for="(article, index) in articles" :key="article.id" class="article-item">
              <div class="article-cover" :class="{ 'has-image': article.cover }">
                <img v-if="article.cover" :src="article.cover" :alt="article.title" />
                <template v-else>
                  <div class="cover-placeholder" :style="{ background: getGradient(index) }">
                    <span class="cover-letter">{{ article.title.charAt(0) }}</span>
                  </div>
                </template>
              </div>
              <div class="article-body">
                <div class="article-meta">
                  <span class="category" v-if="article.category">{{ article.category.name }}</span>
                  <span class="date">{{ formatDate(article.created_at) }}</span>
                </div>
                <h2>
                  <router-link :to="`/article/${article.id}`">{{ article.title }}</router-link>
                </h2>
                <p class="description">{{ article.description || '暂无描述' }}</p>
                <div class="article-footer">
                  <span class="views">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                      <circle cx="12" cy="12" r="3"/>
                    </svg>
                    {{ article.view_count }} 阅读
                  </span>
                  <router-link :to="`/article/${article.id}`" class="read-more">
                    阅读全文
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                  </router-link>
                </div>
              </div>
            </article>
          </div>
          
          <div class="pagination" v-if="total > pageSize">
            <button class="page-btn" :disabled="page <= 1" @click="changePage(page - 1)">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 18l-6-6 6-6"/>
              </svg>
              上一页
            </button>
            <div class="page-info">
              <span class="current">{{ page }}</span>
              <span class="sep">/</span>
              <span class="total">{{ Math.ceil(total / pageSize) }}</span>
            </div>
            <button class="page-btn" :disabled="page >= Math.ceil(total / pageSize)" @click="changePage(page + 1)">
              下一页
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 18l6-6-6-6"/>
              </svg>
            </button>
          </div>
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getArticleList, getArticleCategories } from '@/api'

const route = useRoute()
const loading = ref(false)
const articles = ref([])
const categories = ref([])
const currentCategory = ref(null)
const page = ref(1)
const pageSize = ref(10)
const total = ref(0)

const gradients = [
  'linear-gradient(135deg, #667eea, #764ba2)',
  'linear-gradient(135deg, #f093fb, #f5576c)',
  'linear-gradient(135deg, #4facfe, #00f2fe)',
  'linear-gradient(135deg, #43e97b, #38f9d7)',
  'linear-gradient(135deg, #fa709a, #fee140)',
  'linear-gradient(135deg, #a8edea, #fed6e3)'
]

const getGradient = (i) => gradients[i % gradients.length]
const formatDate = (d) => d ? d.split(' ')[0] : ''

async function fetchArticles() {
  loading.value = true
  try {
    const res = await getArticleList({
      page: page.value,
      page_size: pageSize.value,
      category_id: currentCategory.value || undefined
    })
    articles.value = res.data.list
    total.value = res.data.total
  } finally {
    loading.value = false
  }
}

async function fetchCategories() {
  const res = await getArticleCategories()
  categories.value = res.data
}

function selectCategory(id) {
  currentCategory.value = id
  page.value = 1
  fetchArticles()
}

function changePage(p) {
  page.value = p
  fetchArticles()
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

watch(() => route.query.category, (val) => {
  if (val) currentCategory.value = Number(val)
})

onMounted(() => {
  if (route.query.category) currentCategory.value = Number(route.query.category)
  fetchCategories()
  fetchArticles()
})
</script>

<style lang="scss" scoped>
.article-list-page {
  min-height: 100vh;
  background: var(--gray-50);
}

.page-hero {
  background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
  padding: 120px 0 60px;
  text-align: center;
  color: white;
  
  h1 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
  }
  
  p {
    font-size: 18px;
    opacity: 0.8;
  }
}

.content-wrapper {
  display: flex;
  gap: 32px;
  padding: 40px 0;
}

.sidebar {
  width: 260px;
  flex-shrink: 0;
  
  .category-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    position: sticky;
    top: 100px;
    
    h3 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 16px;
      font-weight: 700;
      color: var(--gray-800);
      margin-bottom: 20px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--gray-100);
      
      svg { color: var(--primary-500); }
    }
    
    ul {
      list-style: none;
      
      li {
        margin-bottom: 4px;
        
        a {
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 12px 16px;
          color: var(--gray-600);
          text-decoration: none;
          border-radius: 10px;
          transition: all 0.2s;
          font-size: 15px;
          
          &:hover {
            background: var(--gray-50);
            color: var(--primary-600);
          }
          
          .count {
            background: var(--gray-100);
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: var(--gray-500);
          }
        }
        
        &.active a {
          background: var(--primary-50);
          color: var(--primary-600);
          font-weight: 600;
          
          .count {
            background: var(--primary-100);
            color: var(--primary-600);
          }
        }
      }
    }
  }
}

.main-content {
  flex: 1;
  min-width: 0;
}

.loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 80px 0;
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
  padding: 80px 0;
  
  .empty-icon {
    font-size: 56px;
    margin-bottom: 16px;
  }
  
  p {
    color: var(--gray-500);
    font-size: 16px;
  }
}

.article-list {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.article-item {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  transition: all 0.3s;
  border: 1px solid var(--gray-100);
  
  &:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    
    .article-cover .cover-placeholder .cover-letter {
      transform: scale(1.1);
    }
  }
  
  .article-cover {
    width: 220px;
    min-height: 180px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--gray-100);
    
    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s;
    }
    
    &.has-image:hover img {
      transform: scale(1.05);
    }
    
    .cover-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .cover-letter {
      font-size: 64px;
      font-weight: 800;
      color: rgba(255, 255, 255, 0.4);
      transition: transform 0.3s;
    }
  }
  
  .article-body {
    flex: 1;
    padding: 28px;
    display: flex;
    flex-direction: column;
    
    .article-meta {
      display: flex;
      gap: 12px;
      margin-bottom: 12px;
      font-size: 13px;
      
      .category {
        background: var(--primary-50);
        color: var(--primary-600);
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
      }
      
      .date {
        color: var(--gray-400);
        display: flex;
        align-items: center;
      }
    }
    
    h2 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 12px;
      line-height: 1.4;
      
      a {
        color: var(--gray-900);
        text-decoration: none;
        transition: color 0.2s;
        
        &:hover {
          color: var(--primary-600);
        }
      }
    }
    
    .description {
      color: var(--gray-500);
      font-size: 15px;
      line-height: 1.7;
      margin-bottom: 16px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      flex: 1;
    }
    
    .article-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 16px;
      border-top: 1px solid var(--gray-100);
      
      .views {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--gray-400);
        
        svg { opacity: 0.7; }
      }
      
      .read-more {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--primary-600);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        
        svg {
          transition: transform 0.2s;
        }
        
        &:hover svg {
          transform: translateX(4px);
        }
      }
    }
  }
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin-top: 40px;
  padding: 24px;
  background: white;
  border-radius: 12px;
  
  .page-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: 1px solid var(--gray-200);
    background: white;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: var(--gray-700);
    cursor: pointer;
    transition: all 0.2s;
    
    &:hover:not(:disabled) {
      border-color: var(--primary-500);
      color: var(--primary-600);
      background: var(--primary-50);
    }
    
    &:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }
  }
  
  .page-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    
    .current {
      font-weight: 700;
      color: var(--primary-600);
      background: var(--primary-50);
      padding: 6px 14px;
      border-radius: 8px;
    }
    
    .sep { color: var(--gray-300); }
    .total { color: var(--gray-500); }
  }
}

@media (max-width: 900px) {
  .content-wrapper {
    flex-direction: column;
  }
  
  .sidebar {
    width: 100%;
    
    .category-card {
      position: static;
    }
  }
  
  .article-item {
    flex-direction: column;
    
    .article-cover {
      width: 100%;
      height: 200px;
      min-height: 200px;
      
      .cover-placeholder {
        height: 100%;
      }
    }
  }
}
</style>
