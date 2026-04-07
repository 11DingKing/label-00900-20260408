<template>
  <div class="app">
    <header class="header" :class="{ scrolled: isScrolled }">
      <div class="container">
        <router-link to="/" class="logo">
          <div class="logo-icon">
            <span>W</span>
          </div>
          <div class="logo-text">
            <span class="title">官方网站</span>
            <span class="subtitle">Official Website</span>
          </div>
        </router-link>
        <nav class="nav">
          <router-link to="/" class="nav-link">首页</router-link>
          <router-link to="/article" class="nav-link">文章中心</router-link>
          <router-link to="/document" class="nav-link">开发文档</router-link>
        </nav>
        <div class="header-actions">
          <a :href="adminUrl" target="_blank" class="admin-btn">
            管理后台
          </a>
        </div>
      </div>
    </header>
    
    <main class="main">
      <router-view />
    </main>
    
    <footer class="footer">
      <div class="container">
        <div class="footer-content">
          <div class="footer-brand">
            <div class="logo-icon"><span>W</span></div>
            <div class="brand-info">
              <h4>官方网站</h4>
              <p>专业的技术文档与资讯平台</p>
            </div>
          </div>
          <div class="footer-links">
            <div class="link-group">
              <h5>快速链接</h5>
              <router-link to="/">首页</router-link>
              <router-link to="/article">文章</router-link>
              <router-link to="/document">文档</router-link>
            </div>
            <div class="link-group">
              <h5>关于我们</h5>
              <router-link to="/about">关于</router-link>
              <router-link to="/contact">联系</router-link>
              <router-link to="/privacy">隐私政策</router-link>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2024 Official Website. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const isScrolled = ref(false)

// 根据当前端口动态计算管理后台地址
const adminUrl = computed(() => {
  const port = window.location.port
  const host = window.location.hostname
  // 开发环境: 18082 -> 18081, 生产环境: 8182 -> 8181
  if (port === '18082') {
    return `http://${host}:18081`
  } else if (port === '8182') {
    return `http://${host}:8181`
  }
  // 默认返回相对于当前端口-1的地址
  const adminPort = parseInt(port || '80') - 1
  return `http://${host}:${adminPort}`
})

function handleScroll() {
  isScrolled.value = window.scrollY > 20
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<style lang="scss" scoped>
.app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(20px);
  transition: all 0.3s;
  
  &.scrolled {
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  }
  
  .container {
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  
  .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    
    .logo-icon {
      width: 44px;
      height: 44px;
      background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
      
      span {
        color: white;
        font-size: 20px;
        font-weight: 700;
      }
    }
    
    .logo-text {
      display: flex;
      flex-direction: column;
      
      .title {
        font-size: 18px;
        font-weight: 700;
        color: var(--gray-900);
        letter-spacing: -0.02em;
      }
      
      .subtitle {
        font-size: 11px;
        color: var(--gray-400);
        text-transform: uppercase;
        letter-spacing: 0.05em;
      }
    }
  }
  
  .nav {
    display: flex;
    gap: 40px;
    
    .nav-link {
      color: var(--gray-600);
      font-size: 15px;
      font-weight: 500;
      text-decoration: none;
      padding: 8px 0;
      position: relative;
      transition: color 0.2s;
      
      &::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        border-radius: 1px;
        transition: width 0.3s;
      }
      
      &:hover,
      &.router-link-active {
        color: var(--primary-600);
        
        &::after {
          width: 100%;
        }
      }
    }
  }
  
  .header-actions {
    .admin-btn {
      display: inline-flex;
      align-items: center;
      padding: 10px 20px;
      background: var(--gray-900);
      color: white;
      font-size: 14px;
      font-weight: 500;
      border-radius: var(--radius-lg);
      text-decoration: none;
      transition: all 0.2s;
      
      &:hover {
        background: var(--gray-800);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      }
    }
  }
}

.main {
  flex: 1;
  margin-top: 80px;
}

.footer {
  background: linear-gradient(180deg, var(--gray-900), #0f0f1a);
  color: var(--gray-400);
  padding: 60px 0 0;
  
  .footer-content {
    display: flex;
    justify-content: space-between;
    padding-bottom: 40px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  
  .footer-brand {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    
    .logo-icon {
      width: 48px;
      height: 48px;
      background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      
      span {
        color: white;
        font-size: 22px;
        font-weight: 700;
      }
    }
    
    .brand-info {
      h4 {
        color: white;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 4px;
      }
      
      p {
        font-size: 14px;
      }
    }
  }
  
  .footer-links {
    display: flex;
    gap: 80px;
    
    .link-group {
      h5 {
        color: white;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 16px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
      }
      
      a {
        display: block;
        color: var(--gray-400);
        font-size: 14px;
        margin-bottom: 10px;
        transition: color 0.2s;
        
        &:hover {
          color: white;
        }
      }
    }
  }
  
  .footer-bottom {
    padding: 24px 0;
    text-align: center;
    
    p {
      font-size: 13px;
    }
  }
}
</style>
