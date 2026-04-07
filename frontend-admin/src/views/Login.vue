<template>
  <div class="login-page">
    <div class="login-bg">
      <div class="bg-shape shape-1"></div>
      <div class="bg-shape shape-2"></div>
      <div class="bg-shape shape-3"></div>
    </div>
    
    <div class="login-container">
      <div class="login-left">
        <div class="brand">
          <div class="brand-icon">
            <el-icon :size="32"><Monitor /></el-icon>
          </div>
          <h1>企业管理控制台</h1>
          <p>Enterprise Management Console</p>
        </div>
        <div class="features">
          <div class="feature-item">
            <el-icon><Check /></el-icon>
            <span>安全可靠的身份认证</span>
          </div>
          <div class="feature-item">
            <el-icon><Check /></el-icon>
            <span>强大的内容管理系统</span>
          </div>
          <div class="feature-item">
            <el-icon><Check /></el-icon>
            <span>可视化页面设计器</span>
          </div>
        </div>
      </div>
      
      <div class="login-right">
        <div class="login-card">
          <div class="login-header">
            <h2>欢迎回来</h2>
            <p>请输入您的账号信息登录系统</p>
          </div>
          
          <el-form ref="formRef" :model="form" :rules="rules" @keyup.enter="handleLogin">
            <el-form-item prop="username">
              <el-input
                v-model="form.username"
                placeholder="请输入用户名"
                size="large"
                :prefix-icon="User"
              />
            </el-form-item>
            
            <el-form-item prop="password">
              <el-input
                v-model="form.password"
                type="password"
                placeholder="请输入密码"
                size="large"
                :prefix-icon="Lock"
                show-password
              />
            </el-form-item>
            
            <div class="login-options">
              <el-checkbox v-model="rememberMe">记住我</el-checkbox>
              <a href="javascript:void(0)" class="forgot-link" @click="showForgotPassword">忘记密码？</a>
            </div>
            
            <el-form-item>
              <el-button
                type="primary"
                size="large"
                :loading="loading"
                @click="handleLogin"
                class="login-btn"
              >
                <span v-if="!loading">登 录</span>
                <span v-else>登录中...</span>
              </el-button>
            </el-form-item>
          </el-form>
          
          <div class="login-footer">
            <p>© 2024 Enterprise Admin. All rights reserved.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- 忘记密码对话框 -->
    <el-dialog
      v-model="forgotDialogVisible"
      title="忘记密码"
      width="420px"
      :close-on-click-modal="false"
      class="forgot-dialog"
    >
      <div class="forgot-content">
        <el-icon class="forgot-icon"><Warning /></el-icon>
        <p class="forgot-desc">如果您忘记了密码，请通过以下方式重置：</p>
        <div class="forgot-options">
          <div class="option-item">
            <el-icon><Message /></el-icon>
            <div class="option-info">
              <span class="option-label">联系管理员</span>
              <span class="option-value">admin@company.com</span>
            </div>
          </div>
          <div class="option-item">
            <el-icon><Phone /></el-icon>
            <div class="option-info">
              <span class="option-label">技术支持热线</span>
              <span class="option-value">400-123-4567</span>
            </div>
          </div>
        </div>
        <p class="forgot-tip">提示：管理员会在验证您的身份后帮助您重置密码</p>
      </div>
      <template #footer>
        <el-button @click="forgotDialogVisible = false">我知道了</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useUserStore } from '@/stores/user'
import { ElMessage } from 'element-plus'
import { User, Lock, Check, Warning, Message, Phone, Monitor } from '@element-plus/icons-vue'

const router = useRouter()
const userStore = useUserStore()

const REMEMBER_KEY = 'admin_remember_me'

const formRef = ref(null)
const loading = ref(false)
const rememberMe = ref(false)
const forgotDialogVisible = ref(false)

const form = reactive({ username: '', password: '' })
const rules = {
  username: [{ required: true, message: '请输入用户名', trigger: 'blur' }],
  password: [{ required: true, message: '请输入密码', trigger: 'blur' }]
}

// 页面加载时检查是否有保存的登录信息
onMounted(() => {
  loadRememberedUser()
})

// 加载记住的用户信息
function loadRememberedUser() {
  const remembered = localStorage.getItem(REMEMBER_KEY)
  if (remembered) {
    try {
      const data = JSON.parse(remembered)
      form.username = data.username || ''
      form.password = data.password ? atob(data.password) : ''
      rememberMe.value = true
    } catch (e) {
      localStorage.removeItem(REMEMBER_KEY)
    }
  }
}

// 保存或清除记住的用户信息
function handleRememberMe() {
  if (rememberMe.value) {
    const data = {
      username: form.username,
      password: btoa(form.password) // 简单编码，非加密
    }
    localStorage.setItem(REMEMBER_KEY, JSON.stringify(data))
  } else {
    localStorage.removeItem(REMEMBER_KEY)
  }
}

// 显示忘记密码对话框
function showForgotPassword() {
  forgotDialogVisible.value = true
}

async function handleLogin() {
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  
  loading.value = true
  try {
    await userStore.login(form.username, form.password)
    // 登录成功后处理记住我
    handleRememberMe()
    ElMessage.success('登录成功，欢迎回来！')
    router.push('/')
  } catch (e) {
    // 错误已在拦截器处理
  } finally {
    loading.value = false
  }
}
</script>

<style lang="scss" scoped>
.login-page {
  width: 100%;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
  position: relative;
  overflow: hidden;
}

.login-bg {
  position: absolute;
  inset: 0;
  overflow: hidden;
  
  .bg-shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.4;
    
    &.shape-1 {
      width: 600px;
      height: 600px;
      background: #818cf8;
      top: -200px;
      right: -100px;
      animation: float 8s ease-in-out infinite;
    }
    
    &.shape-2 {
      width: 400px;
      height: 400px;
      background: #6366f1;
      bottom: -100px;
      left: -100px;
      animation: float 10s ease-in-out infinite reverse;
    }
    
    &.shape-3 {
      width: 300px;
      height: 300px;
      background: #a5b4fc;
      top: 50%;
      left: 30%;
      animation: float 12s ease-in-out infinite;
    }
  }
}

@keyframes float {
  0%, 100% { transform: translateY(0) rotate(0deg); }
  50% { transform: translateY(-30px) rotate(5deg); }
}

.login-container {
  display: flex;
  width: 1000px;
  min-height: 600px;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
  border-radius: 24px;
  overflow: hidden;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  border: 1px solid rgba(255, 255, 255, 0.2);
  position: relative;
  z-index: 1;
}

.login-left {
  flex: 1;
  padding: 60px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  color: white;
  
  .brand {
    margin-bottom: 48px;
    
    .brand-icon {
      width: 64px;
      height: 64px;
      background: linear-gradient(135deg, #818cf8, #6366f1);
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
      box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
    }
    
    h1 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
      letter-spacing: -0.02em;
    }
    
    p {
      font-size: 14px;
      opacity: 0.6;
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }
  }
  
  .features {
    .feature-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 0;
      font-size: 15px;
      opacity: 0.9;
      
      .el-icon {
        width: 24px;
        height: 24px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
      }
    }
  }
}

.login-right {
  width: 440px;
  background: white;
  display: flex;
  align-items: center;
  justify-content: center;
}

.login-card {
  width: 100%;
  padding: 60px 48px;
  
  .login-header {
    margin-bottom: 32px;
    
    h2 {
      font-size: 28px;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: 8px;
    }
    
    p {
      color: var(--gray-500);
      font-size: 14px;
    }
  }
  
  :deep(.el-form-item) {
    margin-bottom: 20px;
  }
  
  :deep(.el-input__wrapper) {
    padding: 4px 16px;
    border-radius: 12px;
    box-shadow: 0 0 0 1px var(--gray-200) inset;
    
    &:hover {
      box-shadow: 0 0 0 1px var(--gray-300) inset;
    }
    
    &.is-focus {
      box-shadow: 0 0 0 2px var(--primary-500) inset;
    }
  }
  
  .login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    
    .forgot-link {
      color: var(--primary-500);
      font-size: 14px;
      text-decoration: none;
      
      &:hover {
        text-decoration: underline;
      }
    }
  }
  
  .login-btn {
    width: 100%;
    height: 48px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
    border: none;
    box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
    
    &:hover {
      background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
    }
  }
  
  .login-footer {
    margin-top: 32px;
    text-align: center;
    
    p {
      color: var(--gray-400);
      font-size: 12px;
    }
  }
}

// 忘记密码对话框样式
.forgot-dialog {
  :deep(.el-dialog) {
    border-radius: 16px;
    overflow: hidden;
  }
  
  :deep(.el-dialog__header) {
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--gray-100);
    margin-right: 0;
  }
  
  :deep(.el-dialog__title) {
    font-weight: 600;
    font-size: 18px;
    color: var(--gray-900);
  }
  
  :deep(.el-dialog__body) {
    padding: 24px;
  }
  
  :deep(.el-dialog__footer) {
    padding: 16px 24px 20px;
    border-top: 1px solid var(--gray-100);
  }
}

.forgot-content {
  text-align: center;
  
  .forgot-icon {
    font-size: 48px;
    color: var(--warning-500);
    margin-bottom: 16px;
  }
  
  .forgot-desc {
    font-size: 14px;
    color: var(--gray-600);
    margin-bottom: 24px;
  }
  
  .forgot-options {
    background: var(--gray-50);
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;
    
    .option-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px;
      background: white;
      border-radius: 8px;
      margin-bottom: 8px;
      
      &:last-child {
        margin-bottom: 0;
      }
      
      .el-icon {
        font-size: 20px;
        color: var(--primary-500);
        flex-shrink: 0;
      }
      
      .option-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        
        .option-label {
          font-size: 12px;
          color: var(--gray-500);
        }
        
        .option-value {
          font-size: 14px;
          color: var(--gray-900);
          font-weight: 500;
        }
      }
    }
  }
  
  .forgot-tip {
    font-size: 12px;
    color: var(--gray-400);
    line-height: 1.6;
  }
}
</style>
