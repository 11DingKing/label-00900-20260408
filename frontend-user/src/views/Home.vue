<template>
  <div class="home">
    <!-- 动态页面内容（从后台页面设计器加载） -->
    <template v-if="pageConfig && pageConfig.components && pageConfig.components.length">
      <DynamicPageRenderer :components="pageConfig.components" :pageSettings="pageConfig.pageSettings || {}" />
    </template>
    
    <!-- 默认静态内容（当没有页面配置时显示） -->
    <template v-else>
    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-bg">
        <div class="bg-gradient"></div>
        <div class="bg-pattern"></div>
        <div class="bg-glow glow-1"></div>
        <div class="bg-glow glow-2"></div>
      </div>
      <div class="container">
        <div class="hero-content">
          <div class="hero-badge">
            <span class="badge-dot"></span>
            <span>全新升级 v1.0 正式发布</span>
          </div>
          <h1>构建卓越的<br/><span class="gradient-text">数字化体验</span></h1>
          <p class="hero-desc">专业的技术文档与资讯平台，为开发者提供最优质的内容服务</p>
          <div class="hero-actions">
            <router-link to="/document" class="btn btn-primary btn-glow">
              <span>开始探索</span>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </router-link>
            <router-link to="/article" class="btn btn-outline">浏览文章</router-link>
          </div>
          <div class="hero-stats">
            <div class="stat-item">
              <span class="stat-value">100+</span>
              <span class="stat-label">技术文档</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <span class="stat-value">50+</span>
              <span class="stat-label">精选文章</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <span class="stat-value">24/7</span>
              <span class="stat-label">在线服务</span>
            </div>
          </div>
        </div>
        <div class="hero-visual">
          <div class="visual-wrapper">
            <!-- 主代码窗口 -->
            <div class="code-window">
              <div class="window-header">
                <div class="window-dots">
                  <span class="dot red"></span>
                  <span class="dot yellow"></span>
                  <span class="dot green"></span>
                </div>
                <span class="window-title">App.vue</span>
              </div>
              <div class="window-body">
                <pre><code><span class="hl-tag">&lt;template&gt;</span>
  <span class="hl-tag">&lt;div</span> <span class="hl-attr">class</span>=<span class="hl-str">"app"</span><span class="hl-tag">&gt;</span>
    <span class="hl-tag">&lt;Header</span> <span class="hl-tag">/&gt;</span>
    <span class="hl-tag">&lt;router-view</span> <span class="hl-tag">/&gt;</span>
    <span class="hl-tag">&lt;Footer</span> <span class="hl-tag">/&gt;</span>
  <span class="hl-tag">&lt;/div&gt;</span>
<span class="hl-tag">&lt;/template&gt;</span></code></pre>
              </div>
            </div>
            <!-- 功能卡片组 -->
            <div class="feature-cards">
              <div class="f-card f-card-1">
                <div class="f-icon blue">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                  </svg>
                </div>
                <div class="f-text">
                  <span class="f-title">开发文档</span>
                  <span class="f-desc">完整API参考</span>
                </div>
                <div class="f-badge">New</div>
              </div>
              <div class="f-card f-card-2">
                <div class="f-icon purple">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                    <polyline points="2 17 12 22 22 17"/>
                    <polyline points="2 12 12 17 22 12"/>
                  </svg>
                </div>
                <div class="f-text">
                  <span class="f-title">技术文章</span>
                  <span class="f-desc">深度技术分享</span>
                </div>
              </div>
              <div class="f-card f-card-3">
                <div class="f-icon green">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                    <line x1="3" y1="9" x2="21" y2="9"/>
                    <line x1="9" y1="21" x2="9" y2="9"/>
                  </svg>
                </div>
                <div class="f-text">
                  <span class="f-title">页面设计</span>
                  <span class="f-desc">可视化编辑器</span>
                </div>
              </div>
            </div>
            <!-- 统计小卡片 -->
            <div class="mini-stats">
              <div class="mini-stat">
                <span class="mini-icon">📊</span>
                <span class="mini-value">12,580</span>
                <span class="mini-label">总访问量</span>
              </div>
            </div>
            <!-- 装饰 -->
            <div class="decor-ring"></div>
          </div>
        </div>
      </div>
      <div class="scroll-hint">
        <div class="mouse"><div class="wheel"></div></div>
        <span>向下滚动</span>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">核心功能</span>
          <h2>为什么选择我们</h2>
          <p>我们提供全方位的内容管理解决方案</p>
        </div>
        <div class="feature-grid">
          <div class="feature-card" v-for="(feature, i) in features" :key="i">
            <div class="feature-icon" :style="{ background: feature.gradient }">
              <component :is="feature.iconComponent" />
            </div>
            <h3>{{ feature.title }}</h3>
            <p>{{ feature.desc }}</p>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Tech Stack -->
    <section class="tech-section">
      <div class="container">
        <div class="tech-header">
          <span class="section-tag">技术栈</span>
          <h2>现代化技术架构</h2>
        </div>
        <div class="tech-grid">
          <div class="tech-item" v-for="tech in techStack" :key="tech.name">
            <div class="tech-logo">{{ tech.icon }}</div>
            <span class="tech-name">{{ tech.name }}</span>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Articles Section -->
    <section class="articles-section">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">最新动态</span>
          <h2>精选文章</h2>
          <p>探索最新的技术文章和行业资讯</p>
        </div>
        <div class="article-grid" v-if="articles.length">
          <article v-for="(article, index) in articles" :key="article.id" class="article-card">
            <div class="article-cover" :style="{ background: getGradient(index) }">
              <span class="cover-letter">{{ article.title.charAt(0) }}</span>
            </div>
            <div class="article-body">
              <div class="article-meta">
                <span class="category">{{ article.category?.name || '未分类' }}</span>
                <span class="date">{{ formatDate(article.created_at) }}</span>
              </div>
              <h3><router-link :to="`/article/${article.id}`">{{ article.title }}</router-link></h3>
              <p>{{ article.description || '暂无描述' }}</p>
            </div>
          </article>
        </div>
        <div class="empty-state" v-else>
          <div class="empty-icon">📝</div>
          <p>暂无文章，敬请期待</p>
        </div>
        <div class="section-footer" v-if="articles.length">
          <router-link to="/article" class="btn btn-secondary">查看全部文章</router-link>
        </div>
      </div>
    </section>
    
    <!-- Docs Section -->
    <section class="docs-section">
      <div class="container">
        <div class="section-header light">
          <span class="section-tag">开发资源</span>
          <h2>开发文档</h2>
          <p>完整的技术文档，助您快速上手</p>
        </div>
        <div class="doc-grid" v-if="docCategories.length">
          <router-link v-for="(cat, index) in docCategories" :key="cat.id" :to="`/document?category=${cat.id}`" class="doc-card">
            <div class="doc-icon" :style="{ background: getDocGradient(index) }">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
              </svg>
            </div>
            <div class="doc-info">
              <h3>{{ cat.name }}</h3>
              <p>查看文档 →</p>
            </div>
          </router-link>
        </div>
        <div class="empty-state light" v-else>
          <div class="empty-icon">📚</div>
          <p>暂无文档分类</p>
        </div>
      </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
      <div class="container">
        <div class="cta-content">
          <div class="cta-icon">🚀</div>
          <h2>准备好开始了吗？</h2>
          <p>立即探索我们的文档和资源，开启您的开发之旅</p>
          <div class="cta-actions">
            <router-link to="/document" class="btn btn-primary btn-lg">开始使用</router-link>
            <router-link to="/article" class="btn btn-outline btn-lg">了解更多</router-link>
          </div>
        </div>
      </div>
    </section>
    
    </template>
  </div>
</template>

<script setup>
import { ref, onMounted, h } from 'vue'
import { getArticleList, getDocumentCategories, getPageConfig } from '@/api'
import DynamicPageRenderer from '@/components/DynamicPageRenderer.vue'

const articles = ref([])
const docCategories = ref([])
const pageConfig = ref(null)

const IconEdit = () => h('svg', { width: 28, height: 28, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', 'stroke-width': 2 }, [
  h('path', { d: 'M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7' }),
  h('path', { d: 'M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z' })
])
const IconPalette = () => h('svg', { width: 28, height: 28, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', 'stroke-width': 2 }, [
  h('path', { d: 'M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.555C21.965 6.012 17.461 2 12 2z' })
])
const IconSearch = () => h('svg', { width: 28, height: 28, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', 'stroke-width': 2 }, [
  h('circle', { cx: 11, cy: 11, r: 8 }),
  h('path', { d: 'm21 21-4.35-4.35' })
])
const IconShield = () => h('svg', { width: 28, height: 28, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', 'stroke-width': 2 }, [
  h('path', { d: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z' })
])

const features = [
  { iconComponent: IconEdit, title: '内容管理', desc: '强大的文章和文档管理系统，支持富文本编辑', gradient: 'linear-gradient(135deg, #3b82f6, #1d4ed8)' },
  { iconComponent: IconPalette, title: '可视化设计', desc: '拖拽式页面设计器，轻松定制页面样式', gradient: 'linear-gradient(135deg, #8b5cf6, #7c3aed)' },
  { iconComponent: IconSearch, title: 'SEO优化', desc: '完善的SEO设置，提升搜索引擎排名', gradient: 'linear-gradient(135deg, #10b981, #059669)' },
  { iconComponent: IconShield, title: '安全防护', desc: 'IP封禁和请求限流，保障系统安全', gradient: 'linear-gradient(135deg, #f59e0b, #d97706)' }
]

const techStack = [
  { icon: '⚡', name: 'Vue 3' },
  { icon: '🎨', name: 'Element Plus' },
  { icon: '🐘', name: 'PHP 7.4' },
  { icon: '🔥', name: 'ThinkPHP 6' },
  { icon: '🐬', name: 'MySQL 8' },
  { icon: '🐳', name: 'Docker' }
]

const gradients = [
  'linear-gradient(135deg, #667eea, #764ba2)',
  'linear-gradient(135deg, #f093fb, #f5576c)',
  'linear-gradient(135deg, #4facfe, #00f2fe)'
]
const docGradients = [
  'linear-gradient(135deg, #667eea, #764ba2)',
  'linear-gradient(135deg, #f093fb, #f5576c)',
  'linear-gradient(135deg, #4facfe, #00f2fe)'
]

const getGradient = (i) => gradients[i % gradients.length]
const getDocGradient = (i) => docGradients[i % docGradients.length]
const formatDate = (d) => d ? d.split(' ')[0] : ''

onMounted(async () => {
  try {
    // 尝试加载首页的页面配置
    const configRes = await getPageConfig('home').catch(() => null)
    if (configRes?.data?.config) {
      pageConfig.value = configRes.data.config
      // 如果有动态配置，不需要加载默认数据
      if (pageConfig.value.components?.length) {
        return
      }
    }
  } catch (e) {
    console.log('未找到页面配置，使用默认布局')
  }
  
  // 加载默认布局所需的数据
  try {
    const [aRes, cRes] = await Promise.all([
      getArticleList({ page: 1, page_size: 3 }),
      getDocumentCategories()
    ])
    articles.value = aRes.data?.list || []
    docCategories.value = cRes.data || []
  } catch (e) { console.error(e) }
})
</script>

<style lang="scss" scoped>
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  
  .hero-bg {
    position: absolute;
    inset: 0;
    .bg-gradient {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
    }
    .bg-pattern {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
      background-size: 40px 40px;
    }
    .bg-glow {
      position: absolute;
      border-radius: 50%;
      filter: blur(100px);
      &.glow-1 {
        top: 5%;
        right: 15%;
        width: 500px;
        height: 500px;
        background: rgba(99, 102, 241, 0.35);
      }
      &.glow-2 {
        bottom: 10%;
        left: 5%;
        width: 400px;
        height: 400px;
        background: rgba(168, 85, 247, 0.25);
      }
    }
  }
  
  .container {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
    padding-top: 60px;
  }
  
  .hero-content {
    color: white;
    
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 20px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 100px;
      font-size: 14px;
      margin-bottom: 28px;
      backdrop-filter: blur(10px);
      
      .badge-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 12px #10b981;
        animation: pulse 2s infinite;
      }
    }
    
    h1 {
      font-size: 56px;
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -0.03em;
      margin-bottom: 24px;
      
      .gradient-text {
        background: linear-gradient(135deg, #818cf8, #c4b5fd, #f0abfc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }
    }
    
    .hero-desc {
      font-size: 18px;
      opacity: 0.7;
      line-height: 1.7;
      margin-bottom: 36px;
      max-width: 480px;
    }
    
    .hero-actions {
      display: flex;
      gap: 16px;
      margin-bottom: 48px;
      
      .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        font-weight: 600;
      }
      .btn-glow {
        box-shadow: 0 0 40px rgba(99, 102, 241, 0.5);
      }
    }
    
    .hero-stats {
      display: inline-flex;
      align-items: center;
      gap: 28px;
      padding: 20px 28px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      backdrop-filter: blur(10px);
      
      .stat-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        .stat-value {
          font-size: 26px;
          font-weight: 800;
          background: linear-gradient(135deg, #fff, #c4b5fd);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
        }
        .stat-label {
          font-size: 13px;
          opacity: 0.6;
        }
      }
      .stat-divider {
        width: 1px;
        height: 36px;
        background: rgba(255, 255, 255, 0.15);
      }
    }
  }

  .hero-visual {
    position: relative;
    
    .visual-wrapper {
      position: relative;
      padding: 40px;
    }
    
    .code-window {
      position: relative;
      z-index: 2;
      background: rgba(15, 15, 30, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
      
      .window-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.04);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        
        .window-dots {
          display: flex;
          gap: 8px;
          .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            &.red { background: #ff5f57; }
            &.yellow { background: #febc2e; }
            &.green { background: #28c840; }
          }
        }
        .window-title {
          font-size: 13px;
          color: rgba(255, 255, 255, 0.5);
          font-family: 'SF Mono', Monaco, monospace;
        }
      }
      
      .window-body {
        padding: 24px;
        pre {
          margin: 0;
          font-family: 'SF Mono', Monaco, Consolas, monospace;
          font-size: 14px;
          line-height: 1.8;
          color: rgba(255, 255, 255, 0.8);
        }
        .hl-tag { color: #f07178; }
        .hl-attr { color: #ffcb6b; }
        .hl-str { color: #c3e88d; }
      }
    }
    
    .feature-cards {
      position: absolute;
      top: 0;
      right: -30px;
      display: flex;
      flex-direction: column;
      gap: 16px;
      z-index: 3;
    }
    
    .f-card {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 18px;
      background: white;
      border-radius: 14px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      min-width: 200px;
      position: relative;
      
      .f-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
        &.blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        &.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        &.green { background: linear-gradient(135deg, #10b981, #059669); }
      }
      
      .f-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
        .f-title {
          font-size: 14px;
          font-weight: 700;
          color: #1f2937;
        }
        .f-desc {
          font-size: 12px;
          color: #6b7280;
        }
      }
      
      .f-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        padding: 4px 10px;
        background: linear-gradient(135deg, #f43f5e, #e11d48);
        color: white;
        font-size: 11px;
        font-weight: 700;
        border-radius: 20px;
      }
      
      &.f-card-1 { animation: float 5s ease-in-out infinite; }
      &.f-card-2 { animation: float 5s ease-in-out infinite 0.5s; }
      &.f-card-3 { animation: float 5s ease-in-out infinite 1s; }
    }
    
    .mini-stats {
      position: absolute;
      bottom: 20px;
      left: 20px;
      z-index: 3;
      
      .mini-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        color: white;
        
        .mini-icon { font-size: 20px; }
        .mini-value {
          font-size: 18px;
          font-weight: 800;
        }
        .mini-label {
          font-size: 12px;
          opacity: 0.7;
        }
      }
    }
    
    .decor-ring {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 450px;
      height: 450px;
      border: 1px dashed rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      z-index: 1;
      animation: rotate 40s linear infinite;
    }
  }
  
  .scroll-hint {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.4);
    font-size: 12px;
    
    .mouse {
      width: 22px;
      height: 34px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-radius: 11px;
      position: relative;
      .wheel {
        width: 3px;
        height: 6px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 2px;
        position: absolute;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        animation: scroll-wheel 1.5s infinite;
      }
    }
  }
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-12px); }
}
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}
@keyframes rotate {
  from { transform: translate(-50%, -50%) rotate(0deg); }
  to { transform: translate(-50%, -50%) rotate(360deg); }
}
@keyframes scroll-wheel {
  0% { opacity: 1; top: 6px; }
  100% { opacity: 0; top: 16px; }
}

.section-header {
  text-align: center;
  margin-bottom: 60px;
  
  .section-tag {
    display: inline-block;
    padding: 8px 18px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
    color: var(--primary-600);
    font-size: 13px;
    font-weight: 600;
    border-radius: 100px;
    margin-bottom: 16px;
    border: 1px solid rgba(99, 102, 241, 0.2);
  }
  
  h2 {
    font-size: 40px;
    font-weight: 800;
    color: var(--gray-900);
    letter-spacing: -0.02em;
    margin-bottom: 16px;
  }
  
  p {
    font-size: 18px;
    color: var(--gray-500);
  }
  
  &.light {
    h2 { color: white; }
    p { color: rgba(255, 255, 255, 0.7); }
    .section-tag {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border-color: rgba(255, 255, 255, 0.2);
    }
  }
}

.features {
  padding: 100px 0;
  background: linear-gradient(180deg, #f8fafc 0%, white 100%);
  
  .feature-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }
  
  .feature-card {
    padding: 32px;
    background: white;
    border-radius: 20px;
    border: 1px solid var(--gray-100);
    transition: all 0.3s;
    
    &:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
    
    .feature-icon {
      width: 60px;
      height: 60px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      color: white;
    }
    
    h3 {
      font-size: 18px;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: 10px;
    }
    
    p {
      font-size: 14px;
      color: var(--gray-500);
      line-height: 1.6;
    }
  }
}

.tech-section {
  padding: 60px 0;
  background: white;
  border-top: 1px solid var(--gray-100);
  
  .tech-header {
    text-align: center;
    margin-bottom: 40px;
    
    .section-tag {
      display: inline-block;
      padding: 8px 18px;
      background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
      color: var(--primary-600);
      font-size: 13px;
      font-weight: 600;
      border-radius: 100px;
      margin-bottom: 16px;
      border: 1px solid rgba(99, 102, 241, 0.2);
    }
    
    h2 {
      font-size: 28px;
      font-weight: 800;
      color: var(--gray-900);
    }
  }
  
  .tech-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
  }
  
  .tech-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    
    .tech-logo {
      width: 64px;
      height: 64px;
      background: var(--gray-50);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      border: 1px solid var(--gray-100);
      transition: all 0.3s;
      
      &:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      }
    }
    
    .tech-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--gray-600);
    }
  }
}

.articles-section {
  padding: 100px 0;
  background: var(--gray-50);
  
  .article-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 40px;
  }
  
  .article-card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: all 0.3s;
    border: 1px solid var(--gray-100);
    
    &:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
    
    .article-cover {
      height: 160px;
      display: flex;
      align-items: center;
      justify-content: center;
      
      .cover-letter {
        font-size: 64px;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.4);
      }
    }
    
    .article-body {
      padding: 24px;
      
      .article-meta {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 12px;
        
        .category {
          color: var(--primary-600);
          font-weight: 600;
          background: var(--primary-50);
          padding: 4px 10px;
          border-radius: 6px;
        }
        .date {
          color: var(--gray-400);
          display: flex;
          align-items: center;
        }
      }
      
      h3 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.4;
        
        a {
          color: var(--gray-900);
          text-decoration: none;
          &:hover { color: var(--primary-600); }
        }
      }
      
      p {
        font-size: 14px;
        color: var(--gray-500);
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
    }
  }
  
  .section-footer { text-align: center; }
  
  .empty-state {
    text-align: center;
    padding: 60px 0;
    .empty-icon { font-size: 48px; margin-bottom: 16px; }
    p { color: var(--gray-500); }
    &.light p { color: rgba(255, 255, 255, 0.6); }
  }
}

.docs-section {
  padding: 100px 0;
  background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
  position: relative;
  
  &::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 40px 40px;
  }
  
  .container { position: relative; z-index: 1; }
  
  .doc-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
  
  .doc-card {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 24px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    text-decoration: none;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
    
    &:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-4px);
    }
    
    .doc-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      flex-shrink: 0;
    }
    
    .doc-info {
      flex: 1;
      h3 {
        font-size: 16px;
        font-weight: 700;
        color: white;
        margin-bottom: 4px;
      }
      p {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.5);
      }
    }
  }
}

.cta-section {
  padding: 100px 0;
  background: white;
  
  .cta-content {
    text-align: center;
    max-width: 550px;
    margin: 0 auto;
    
    .cta-icon {
      font-size: 52px;
      margin-bottom: 20px;
      display: inline-block;
    }
    
    h2 {
      font-size: 36px;
      font-weight: 800;
      color: var(--gray-900);
      margin-bottom: 16px;
    }
    
    p {
      font-size: 17px;
      color: var(--gray-500);
      margin-bottom: 32px;
    }
    
    .cta-actions {
      display: flex;
      gap: 16px;
      justify-content: center;
      
      .btn-lg { padding: 14px 28px; font-size: 15px; }
      .btn-outline {
        border-color: var(--gray-300);
        color: var(--gray-700);
        &:hover {
          border-color: var(--gray-400);
          background: var(--gray-50);
        }
      }
    }
  }
}

@media (max-width: 1200px) {
  .hero .container {
    grid-template-columns: 1fr;
    text-align: center;
    gap: 60px;
  }
  .hero-content {
    .hero-desc { margin: 0 auto 36px; }
    .hero-actions { justify-content: center; }
    .hero-stats { margin: 0 auto; }
  }
  .hero-visual { display: none; }
  .features .feature-grid { grid-template-columns: repeat(2, 1fr); }
  .articles-section .article-grid { grid-template-columns: repeat(2, 1fr); }
  .docs-section .doc-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
  .hero .hero-content h1 { font-size: 36px; }
  .features .feature-grid,
  .articles-section .article-grid,
  .docs-section .doc-grid { grid-template-columns: 1fr; }
  .section-header h2 { font-size: 28px; }
  .tech-section .tech-grid { gap: 20px; }
}
</style>
