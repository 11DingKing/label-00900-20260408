<template>
  <div class="static-page">
    <div class="container">
      <div class="page-header">
        <h1>隐私政策</h1>
        <p class="subtitle">我们重视您的隐私保护</p>
      </div>
      
      <div class="page-content">
        <section class="section">
          <h2>信息收集</h2>
          <p>我们可能会收集以下类型的信息：</p>
          <ul>
            <li>您主动提供的信息，如注册信息、反馈意见等</li>
            <li>自动收集的信息，如IP地址、浏览器类型、访问时间等</li>
            <li>Cookie和类似技术收集的信息</li>
          </ul>
        </section>
        
        <section class="section">
          <h2>信息使用</h2>
          <p>我们收集的信息将用于：</p>
          <ul>
            <li>提供、维护和改进我们的服务</li>
            <li>发送服务相关的通知</li>
            <li>监测和分析使用趋势</li>
            <li>保护我们的服务和用户安全</li>
          </ul>
        </section>
        
        <section class="section">
          <h2>信息保护</h2>
          <p>我们采取适当的技术和组织措施来保护您的个人信息，包括但不限于：</p>
          <ul>
            <li>数据加密传输</li>
            <li>访问控制机制</li>
            <li>定期安全审计</li>
          </ul>
        </section>
        
        <section class="section">
          <h2>第三方服务</h2>
          <p>我们的服务可能包含指向第三方网站的链接。这些第三方网站有其自己的隐私政策，我们建议您在访问时查阅。</p>
        </section>
        
        <section class="section">
          <h2>政策更新</h2>
          <p>我们可能会不时更新本隐私政策。更新后的政策将在本页面发布，建议您定期查阅。</p>
        </section>
        
        <section class="section">
          <h2>联系我们</h2>
          <p>如果您对本隐私政策有任何疑问，请通过以下方式联系我们：</p>
          <p><strong>邮箱：</strong>privacy@example.com</p>
        </section>
        
        <div class="update-date">
          <p>最后更新日期：2024年1月1日</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(() => {
  document.title = '隐私政策 - 官方网站'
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
  margin-bottom: 32px;
  
  h2 {
    font-size: 20px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 2px solid var(--primary-100);
  }
  
  p {
    font-size: 15px;
    line-height: 1.8;
    color: var(--gray-600);
    margin-bottom: 12px;
  }
  
  ul {
    margin: 12px 0;
    padding-left: 24px;
    
    li {
      font-size: 15px;
      line-height: 1.8;
      color: var(--gray-600);
      margin-bottom: 8px;
    }
  }
}

.update-date {
  margin-top: 40px;
  padding-top: 20px;
  border-top: 1px solid var(--gray-100);
  text-align: center;
  
  p {
    font-size: 13px;
    color: var(--gray-400);
  }
}

@media (max-width: 768px) {
  .page-header h1 {
    font-size: 32px;
  }
  
  .page-content {
    padding: 24px;
  }
}
</style>
