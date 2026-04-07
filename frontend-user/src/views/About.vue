<template>
  <div class="static-page">
    <div class="container">
      <div class="page-header">
        <h1>关于我们</h1>
        <p class="subtitle">了解我们的故事和愿景</p>
      </div>
      
      <div class="page-content">
        <section class="section">
          <h2>我们是谁</h2>
          <p>我们是一家专注于技术创新的团队，致力于为用户提供高质量的技术文档和资讯服务。</p>
        </section>
        
        <section class="section">
          <h2>我们的使命</h2>
          <p>让技术知识触手可及，帮助每一位开发者成长。我们相信，优质的文档和教程是推动技术进步的重要力量。</p>
        </section>
        
        <section class="section">
          <h2>核心价值观</h2>
          <div class="values">
            <div class="value-item">
              <div class="icon">🎯</div>
              <h3>专注</h3>
              <p>专注于技术内容的质量和准确性</p>
            </div>
            <div class="value-item">
              <div class="icon">💡</div>
              <h3>创新</h3>
              <p>持续探索更好的内容呈现方式</p>
            </div>
            <div class="value-item">
              <div class="icon">🤝</div>
              <h3>共享</h3>
              <p>知识共享，共同进步</p>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(() => {
  document.title = '关于我们 - 官方网站'
})
</script>

<style lang="scss" scoped>
.static-page {
  min-height: 100vh;
  padding: 100px 0 60px;
  background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}

.page-header {
  text-align: center;
  margin-bottom: 60px;
  
  h1 {
    font-size: 42px;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 16px;
  }
  
  .subtitle {
    font-size: 18px;
    color: var(--gray-500);
  }
}

.page-content {
  max-width: 800px;
  margin: 0 auto;
  background: white;
  border-radius: 20px;
  padding: 48px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
}

.section {
  margin-bottom: 40px;
  
  &:last-child {
    margin-bottom: 0;
  }
  
  h2 {
    font-size: 24px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--primary-100);
  }
  
  p {
    font-size: 16px;
    line-height: 1.8;
    color: var(--gray-600);
  }
}

.values {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  margin-top: 24px;
  
  .value-item {
    text-align: center;
    padding: 24px;
    background: var(--gray-50);
    border-radius: 16px;
    
    .icon {
      font-size: 36px;
      margin-bottom: 12px;
    }
    
    h3 {
      font-size: 18px;
      font-weight: 600;
      color: var(--gray-800);
      margin-bottom: 8px;
    }
    
    p {
      font-size: 14px;
      color: var(--gray-500);
    }
  }
}

@media (max-width: 768px) {
  .page-header h1 {
    font-size: 32px;
  }
  
  .page-content {
    padding: 24px;
  }
  
  .values {
    grid-template-columns: 1fr;
  }
}
</style>
