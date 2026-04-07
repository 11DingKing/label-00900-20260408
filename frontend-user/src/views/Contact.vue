<template>
  <div class="static-page">
    <div class="container">
      <div class="page-header">
        <h1>联系我们</h1>
        <p class="subtitle">我们期待与您的交流</p>
      </div>
      
      <div class="page-content">
        <div class="contact-grid">
          <div class="contact-card">
            <div class="icon">📧</div>
            <h3>邮箱</h3>
            <p>contact@example.com</p>
          </div>
          
          <div class="contact-card">
            <div class="icon">📞</div>
            <h3>电话</h3>
            <p>400-123-4567</p>
          </div>
          
          <div class="contact-card">
            <div class="icon">📍</div>
            <h3>地址</h3>
            <p>中国北京市朝阳区</p>
          </div>
          
          <div class="contact-card">
            <div class="icon">🕐</div>
            <h3>工作时间</h3>
            <p>周一至周五 9:00-18:00</p>
          </div>
        </div>
        
        <section class="section">
          <h2>给我们留言</h2>
          <p>如果您有任何问题或建议，欢迎通过以上方式与我们联系。我们会在24小时内给您回复。</p>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(() => {
  document.title = '联系我们 - 官方网站'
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

.contact-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
  margin-bottom: 40px;
}

.contact-card {
  text-align: center;
  padding: 32px 24px;
  background: linear-gradient(135deg, var(--gray-50), #f0f4ff);
  border-radius: 16px;
  border: 1px solid var(--gray-100);
  
  .icon {
    font-size: 40px;
    margin-bottom: 16px;
  }
  
  h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 8px;
  }
  
  p {
    font-size: 15px;
    color: var(--gray-600);
  }
}

.section {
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

@media (max-width: 768px) {
  .page-header h1 {
    font-size: 32px;
  }
  
  .page-content {
    padding: 24px;
  }
  
  .contact-grid {
    grid-template-columns: 1fr;
  }
}
</style>
