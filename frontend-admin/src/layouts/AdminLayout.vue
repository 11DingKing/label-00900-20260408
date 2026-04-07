<template>
  <el-container class="admin-layout">
    <el-aside width="260px" class="sidebar">
      <div class="logo">
        <div class="logo-icon">
          <el-icon :size="24"><Monitor /></el-icon>
        </div>
        <div class="logo-text">
          <span class="title">管理控制台</span>
          <span class="subtitle">Enterprise Admin</span>
        </div>
      </div>
      
      <div class="menu-wrapper">
        <el-menu
          :default-active="route.path"
          router
          background-color="transparent"
          text-color="rgba(255,255,255,0.7)"
          active-text-color="#ffffff"
        >
          <el-menu-item index="/dashboard">
            <el-icon><Odometer /></el-icon>
            <span>控制台</span>
          </el-menu-item>
          
          <div class="menu-group-title">内容管理</div>
          
          <el-sub-menu index="article">
            <template #title>
              <el-icon><Document /></el-icon>
              <span>文章管理</span>
            </template>
            <el-menu-item index="/article">文章列表</el-menu-item>
            <el-menu-item index="/article-category">文章分类</el-menu-item>
          </el-sub-menu>
          
          <el-sub-menu index="document">
            <template #title>
              <el-icon><Notebook /></el-icon>
              <span>文档管理</span>
            </template>
            <el-menu-item index="/document">文档列表</el-menu-item>
            <el-menu-item index="/document-category">文档分类</el-menu-item>
          </el-sub-menu>
          
          <div class="menu-group-title">系统设置</div>
          
          <el-menu-item index="/seo">
            <el-icon><Search /></el-icon>
            <span>SEO优化</span>
          </el-menu-item>
          
          <el-menu-item index="/page-config">
            <el-icon><Grid /></el-icon>
            <span>页面设计器</span>
          </el-menu-item>
          
          <el-menu-item index="/ip-blacklist">
            <el-icon><Warning /></el-icon>
            <span>安全中心</span>
          </el-menu-item>
        </el-menu>
      </div>
      
      <div class="sidebar-footer">
        <div class="version-info">
          <span>v1.0.0</span>
          <span class="dot"></span>
          <span>稳定版</span>
        </div>
      </div>
    </el-aside>
    
    <el-container class="main-container">
      <el-header class="header">
        <div class="header-left">
          <el-breadcrumb separator="/">
            <el-breadcrumb-item :to="{ path: '/' }">
              <el-icon><HomeFilled /></el-icon>
            </el-breadcrumb-item>
            <el-breadcrumb-item>{{ route.meta.title }}</el-breadcrumb-item>
          </el-breadcrumb>
        </div>
        <div class="header-right">
          <div class="header-actions">
            <el-tooltip content="刷新" placement="bottom">
              <el-button :icon="Refresh" circle @click="handleRefresh" />
            </el-tooltip>
            <el-tooltip content="全屏" placement="bottom">
              <el-button :icon="FullScreen" circle @click="toggleFullscreen" />
            </el-tooltip>
          </div>
          <el-dropdown @command="handleCommand" trigger="click">
            <div class="user-info">
              <el-avatar :size="36" class="user-avatar">
                {{ (userStore.userInfo?.nickname || '管理员').charAt(0) }}
              </el-avatar>
              <div class="user-detail">
                <span class="username">{{ userStore.userInfo?.nickname || '管理员' }}</span>
                <span class="role">超级管理员</span>
              </div>
              <el-icon class="arrow"><ArrowDown /></el-icon>
            </div>
            <template #dropdown>
              <el-dropdown-menu>
                <el-dropdown-item command="logout">
                  <el-icon><SwitchButton /></el-icon>
                  退出登录
                </el-dropdown-item>
              </el-dropdown-menu>
            </template>
          </el-dropdown>
        </div>
      </el-header>
      
      <el-main class="main">
        <transition name="fade" mode="out-in">
          <router-view />
        </transition>
      </el-main>
    </el-container>
  </el-container>
</template>

<script setup>
import { useRoute, useRouter } from 'vue-router'
import { useUserStore } from '@/stores/user'
import { Refresh, FullScreen, ArrowDown, HomeFilled, SwitchButton } from '@element-plus/icons-vue'
import { ElMessage } from 'element-plus'

const route = useRoute()
const router = useRouter()
const userStore = useUserStore()

function handleCommand(command) {
  if (command === 'logout') {
    userStore.logout()
    ElMessage.success('退出成功')
    router.push('/login')
  }
}

function handleRefresh() {
  ElMessage.success('页面刷新中...')
  setTimeout(() => {
    window.location.reload()
  }, 300)
}

function toggleFullscreen() {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen()
  } else {
    document.exitFullscreen()
  }
}
</script>

<style lang="scss" scoped>
.admin-layout {
  height: 100vh;
  background: var(--gray-100);
}

.sidebar {
  background: linear-gradient(180deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%);
  display: flex;
  flex-direction: column;
  box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
  
  .logo {
    height: 72px;
    display: flex;
    align-items: center;
    padding: 0 20px;
    gap: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    
    .logo-icon {
      width: 42px;
      height: 42px;
      background: linear-gradient(135deg, #818cf8, #6366f1);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }
    
    .logo-text {
      display: flex;
      flex-direction: column;
      
      .title {
        color: white;
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -0.02em;
      }
      
      .subtitle {
        color: rgba(255, 255, 255, 0.5);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
      }
    }
  }
  
  .menu-wrapper {
    flex: 1;
    overflow-y: auto;
    padding: 16px 12px;
    
    .menu-group-title {
      color: rgba(255, 255, 255, 0.4);
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      padding: 20px 16px 8px;
    }
    
    :deep(.el-menu) {
      background: transparent !important;
      
      .el-menu-item,
      .el-sub-menu__title {
        height: 44px;
        line-height: 44px;
        border-radius: 10px;
        margin: 4px 0;
        
        &:hover {
          background: rgba(255, 255, 255, 0.08) !important;
        }
        
        &.is-active {
          background: linear-gradient(135deg, rgba(129, 140, 248, 0.3), rgba(99, 102, 241, 0.3)) !important;
          box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
          
          &::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: linear-gradient(180deg, #818cf8, #6366f1);
            border-radius: 0 4px 4px 0;
          }
        }
      }
      
      .el-sub-menu .el-menu-item {
        padding-left: 52px !important;
        height: 40px;
        line-height: 40px;
      }
    }
  }
  
  .sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    
    .version-info {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      color: rgba(255, 255, 255, 0.4);
      font-size: 12px;
      
      .dot {
        width: 4px;
        height: 4px;
        background: #10b981;
        border-radius: 50%;
      }
    }
  }
}

.main-container {
  background: var(--gray-50);
}

.header {
  height: 72px;
  background: white;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 24px;
  border-bottom: 1px solid var(--gray-100);
  
  .header-left {
    :deep(.el-breadcrumb) {
      font-size: 14px;
      
      .el-breadcrumb__inner {
        color: var(--gray-500);
        
        &.is-link:hover {
          color: var(--primary-500);
        }
      }
      
      .el-breadcrumb__item:last-child .el-breadcrumb__inner {
        color: var(--gray-900);
        font-weight: 500;
      }
    }
  }
  
  .header-right {
    display: flex;
    align-items: center;
    gap: 16px;
    
    .header-actions {
      display: flex;
      gap: 8px;
      
      .el-button {
        border: none;
        background: var(--gray-100);
        color: var(--gray-600);
        
        &:hover {
          background: var(--gray-200);
          color: var(--gray-900);
        }
      }
    }
    
    .user-info {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 8px 12px;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.2s;
      
      &:hover {
        background: var(--gray-100);
      }
      
      .user-avatar {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        font-weight: 600;
      }
      
      .user-detail {
        display: flex;
        flex-direction: column;
        
        .username {
          font-size: 14px;
          font-weight: 600;
          color: var(--gray-900);
        }
        
        .role {
          font-size: 12px;
          color: var(--gray-500);
        }
      }
      
      .arrow {
        color: var(--gray-400);
        font-size: 12px;
      }
    }
  }
}

.main {
  padding: 24px;
  overflow-y: auto;
  background: var(--gray-50);
}

// 页面切换动画
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-enter-from {
  opacity: 0;
  transform: translateY(10px);
}

.fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
