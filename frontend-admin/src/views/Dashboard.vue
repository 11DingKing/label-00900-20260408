<template>
  <div class="dashboard animate-fade-in">
    <!-- 欢迎横幅 -->
    <div class="welcome-banner">
      <div class="welcome-content">
        <div class="welcome-text">
          <h1>{{ greeting }}，{{ userStore.userInfo?.nickname || '管理员' }} 👋</h1>
          <p>欢迎回到管理控制台，今天是 {{ currentDate }}</p>
        </div>
        <div class="welcome-illustration">
          <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 150'%3E%3Crect fill='%236366f1' opacity='0.1' width='200' height='150' rx='10'/%3E%3Ccircle fill='%236366f1' cx='100' cy='75' r='40' opacity='0.2'/%3E%3Cpath fill='%236366f1' d='M80 60h40v30H80z' opacity='0.3'/%3E%3C/svg%3E" alt="" />
        </div>
      </div>
    </div>
    
    <!-- 统计卡片 -->
    <div class="stats-grid">
      <div class="stat-card" v-for="(stat, index) in statCards" :key="index">
        <div class="stat-icon" :style="{ background: stat.gradient }">
          <el-icon :size="24"><component :is="stat.icon" /></el-icon>
        </div>
        <div class="stat-info">
          <span class="stat-value">{{ stat.value }}</span>
          <span class="stat-label">{{ stat.label }}</span>
        </div>
        <div class="stat-trend" :class="stat.trend > 0 ? 'up' : 'down'">
          <el-icon><component :is="stat.trend > 0 ? 'TrendCharts' : 'TrendCharts'" /></el-icon>
          <span>{{ Math.abs(stat.trend) }}%</span>
        </div>
      </div>
    </div>
    
    <!-- 快捷操作 -->
    <div class="quick-actions page-card">
      <div class="section-header">
        <h3>快捷操作</h3>
        <span class="section-desc">常用功能入口</span>
      </div>
      <div class="action-grid">
        <div class="action-item" @click="$router.push('/article/create')">
          <div class="action-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
            <el-icon :size="24"><EditPen /></el-icon>
          </div>
          <span class="action-label">发布文章</span>
        </div>
        <div class="action-item" @click="$router.push('/document/create')">
          <div class="action-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <el-icon :size="24"><Document /></el-icon>
          </div>
          <span class="action-label">添加文档</span>
        </div>
        <div class="action-item" @click="$router.push('/page-config')">
          <div class="action-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <el-icon :size="24"><Grid /></el-icon>
          </div>
          <span class="action-label">页面设计</span>
        </div>
        <div class="action-item" @click="$router.push('/seo')">
          <div class="action-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <el-icon :size="24"><Search /></el-icon>
          </div>
          <span class="action-label">SEO优化</span>
        </div>
        <div class="action-item" @click="$router.push('/ip-blacklist')">
          <div class="action-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <el-icon :size="24"><Warning /></el-icon>
          </div>
          <span class="action-label">安全中心</span>
        </div>
        <div class="action-item" @click="$router.push('/article-category')">
          <div class="action-icon" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
            <el-icon :size="24"><Folder /></el-icon>
          </div>
          <span class="action-label">分类管理</span>
        </div>
      </div>
    </div>
    
    <!-- 最近活动 -->
    <div class="recent-section">
      <div class="recent-articles page-card">
        <div class="section-header">
          <h3>最新文章</h3>
          <span class="view-all-link" @click="$router.push('/article')">查看全部</span>
        </div>
        <div class="article-list">
          <div v-for="article in recentArticles" :key="article.id" class="article-item">
            <div class="article-cover">
              <span>{{ article.title.charAt(0) }}</span>
            </div>
            <div class="article-info">
              <h4>{{ article.title }}</h4>
              <p>{{ article.category?.name }} · {{ formatDate(article.created_at) }}</p>
            </div>
            <el-tag size="small" :type="article.status === 1 ? 'success' : 'info'">
              {{ article.status === 1 ? '已发布' : '草稿' }}
            </el-tag>
          </div>
          <div v-if="recentArticles.length === 0" class="empty-state">
            <el-icon :size="48"><Document /></el-icon>
            <p>暂无文章</p>
          </div>
        </div>
      </div>
      
      <div class="system-info page-card">
        <div class="section-header">
          <h3>系统信息</h3>
        </div>
        <div class="info-list">
          <div class="info-item">
            <span class="info-label">系统版本</span>
            <span class="info-value">v1.0.0</span>
          </div>
          <div class="info-item">
            <span class="info-label">PHP版本</span>
            <span class="info-value">7.3</span>
          </div>
          <div class="info-item">
            <span class="info-label">框架版本</span>
            <span class="info-value">ThinkPHP 6.0</span>
          </div>
          <div class="info-item">
            <span class="info-label">数据库</span>
            <span class="info-value">MySQL 8.0</span>
          </div>
          <div class="info-item">
            <span class="info-label">运行环境</span>
            <span class="info-value">Docker</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useUserStore } from '@/stores/user'
import { getArticleList } from '@/api/article'
import { getDocumentList } from '@/api/document'
import { getPageConfigList } from '@/api/pageConfig'
import { getIpBlacklist } from '@/api/ip'

const userStore = useUserStore()
const recentArticles = ref([])

const greeting = computed(() => {
  const hour = new Date().getHours()
  if (hour < 12) return '早上好'
  if (hour < 18) return '下午好'
  return '晚上好'
})

const currentDate = computed(() => {
  const d = new Date()
  const days = ['星期日', '星期一', '星期二', '星期三', '星期四', '星期五', '星期六']
  return `${d.getFullYear()}年${d.getMonth() + 1}月${d.getDate()}日 ${days[d.getDay()]}`
})

const statCards = ref([
  { icon: 'Document', label: '文章总数', value: 0, trend: 12, gradient: 'linear-gradient(135deg, #3b82f6, #1d4ed8)' },
  { icon: 'Notebook', label: '文档总数', value: 0, trend: 8, gradient: 'linear-gradient(135deg, #10b981, #059669)' },
  { icon: 'Grid', label: '页面配置', value: 0, trend: 5, gradient: 'linear-gradient(135deg, #f59e0b, #d97706)' },
  { icon: 'Warning', label: '封禁IP', value: 0, trend: -3, gradient: 'linear-gradient(135deg, #ef4444, #dc2626)' }
])

function formatDate(date) {
  if (!date) return ''
  return date.split(' ')[0]
}

onMounted(async () => {
  try {
    const [articles, documents, pages, ips] = await Promise.all([
      getArticleList({ page: 1, page_size: 5 }),
      getDocumentList({ page: 1, page_size: 1 }),
      getPageConfigList({ page: 1, page_size: 1 }),
      getIpBlacklist({ page: 1, page_size: 1 })
    ])
    statCards.value[0].value = articles.data.total
    statCards.value[1].value = documents.data.total
    statCards.value[2].value = pages.data.total
    statCards.value[3].value = ips.data.total
    recentArticles.value = articles.data.list
  } catch (e) {
    // ignore
  }
})
</script>

<style lang="scss" scoped>
.dashboard {
  max-width: 1400px;
  margin: 0 auto;
}

.welcome-banner {
  background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
  border-radius: var(--radius-xl);
  padding: 32px 40px;
  margin-bottom: 24px;
  position: relative;
  overflow: hidden;
  
  &::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
  }
  
  .welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 1;
  }
  
  .welcome-text {
    h1 {
      font-size: 28px;
      font-weight: 700;
      color: white;
      margin-bottom: 8px;
    }
    
    p {
      color: rgba(255, 255, 255, 0.8);
      font-size: 15px;
    }
  }
  
  .welcome-illustration {
    img {
      width: 180px;
      opacity: 0.8;
    }
  }
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-bottom: 24px;
}

.stat-card {
  background: white;
  border-radius: var(--radius-xl);
  padding: 24px;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: var(--shadow-sm);
  border: 1px solid var(--gray-100);
  transition: all var(--transition-base);
  
  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
  }
  
  .stat-icon {
    width: 56px;
    height: 56px;
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
  }
  
  .stat-info {
    flex: 1;
    
    .stat-value {
      display: block;
      font-size: 28px;
      font-weight: 700;
      color: var(--gray-900);
      line-height: 1.2;
    }
    
    .stat-label {
      font-size: 13px;
      color: var(--gray-500);
    }
  }
  
  .stat-trend {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    font-weight: 500;
    padding: 4px 8px;
    border-radius: var(--radius-full);
    
    &.up {
      background: var(--success-50);
      color: var(--success-600);
    }
    
    &.down {
      background: var(--danger-50);
      color: var(--danger-600);
    }
  }
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  
  h3 {
    font-size: 18px;
    font-weight: 600;
    color: var(--gray-900);
  }
  
  .section-desc {
    font-size: 13px;
    color: var(--gray-500);
  }
  
  .view-all-link {
    font-size: 14px;
    color: var(--primary-600);
    cursor: pointer;
    transition: color var(--transition-base);
    
    &:hover {
      color: var(--primary-700);
    }
  }
}

.quick-actions {
  margin-bottom: 24px;
  
  .action-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
  }
  
  .action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 20px;
    background: var(--gray-50);
    border-radius: var(--radius-lg);
    cursor: pointer;
    transition: all var(--transition-base);
    
    &:hover {
      background: var(--gray-100);
      transform: translateY(-2px);
      
      .action-icon {
        transform: scale(1.1);
      }
    }
    
    .action-icon {
      width: 52px;
      height: 52px;
      border-radius: var(--radius-lg);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      transition: transform var(--transition-base);
    }
    
    .action-label {
      font-size: 13px;
      font-weight: 500;
      color: var(--gray-700);
    }
  }
}

.recent-section {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 24px;
}

.recent-articles {
  .article-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  
  .article-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: var(--gray-50);
    border-radius: var(--radius-lg);
    transition: all var(--transition-base);
    
    &:hover {
      background: var(--gray-100);
    }
    
    .article-cover {
      width: 48px;
      height: 48px;
      background: linear-gradient(135deg, var(--primary-400), var(--primary-600));
      border-radius: var(--radius-md);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
      font-size: 18px;
      flex-shrink: 0;
    }
    
    .article-info {
      flex: 1;
      min-width: 0;
      
      h4 {
        font-size: 14px;
        font-weight: 500;
        color: var(--gray-900);
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      
      p {
        font-size: 12px;
        color: var(--gray-500);
      }
    }
  }
  
  .empty-state {
    text-align: center;
    padding: 40px;
    color: var(--gray-400);
    
    p {
      margin-top: 12px;
    }
  }
}

.system-info {
  .info-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }
  
  .info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background: var(--gray-50);
    border-radius: var(--radius-md);
    
    .info-label {
      font-size: 13px;
      color: var(--gray-600);
    }
    
    .info-value {
      font-size: 13px;
      font-weight: 500;
      color: var(--gray-900);
    }
  }
}
</style>
