<template>
  <div class="page-designer">
    <div class="designer-header">
      <div class="header-left">
        <el-button @click="$router.back()">
          <el-icon><ArrowLeft /></el-icon>
          返回
        </el-button>
        <span class="page-name">{{ pageConfig?.page_name }}</span>
      </div>
      <div class="header-right">
        <el-button type="primary" :loading="saving" @click="handleSave">
          <el-icon><Check /></el-icon>
          保存配置
        </el-button>
      </div>
    </div>
    
    <div class="designer-body">
      <!-- 左侧组件面板 -->
      <div class="component-panel">
        <h3>组件库</h3>
        <div class="component-list">
          <div
            v-for="comp in componentTypes"
            :key="comp.type"
            class="component-item"
            draggable="true"
            @dragstart="handleDragStart($event, comp)"
          >
            <el-icon :size="24"><component :is="comp.icon" /></el-icon>
            <span>{{ comp.name }}</span>
          </div>
        </div>
      </div>
      
      <!-- 中间画布 -->
      <div class="canvas-panel">
        <div
          class="canvas"
          @dragover.prevent
          @drop="handleDrop"
        >
          <div v-if="config.components.length === 0" class="canvas-empty">
            拖拽组件到此处
          </div>
          <draggable
            v-model="config.components"
            item-key="id"
            handle=".drag-handle"
            ghost-class="ghost"
          >
            <template #item="{ element, index }">
              <div
                class="canvas-item"
                :class="{ active: selectedIndex === index }"
                :style="getComponentStyle(element)"
                @click="selectComponent(index)"
              >
                <div class="drag-handle">
                  <el-icon><Rank /></el-icon>
                </div>
                <div class="component-content">
                  <component :is="getPreviewComponent(element.type)" :config="element" />
                </div>
                <div class="component-actions">
                  <el-button type="danger" link size="small" @click.stop="removeComponent(index)">
                    <el-icon><Delete /></el-icon>
                  </el-button>
                </div>
              </div>
            </template>
          </draggable>
        </div>
      </div>
      
      <!-- 右侧属性面板 -->
      <div class="property-panel">
        <el-tabs v-model="propertyTab" class="property-tabs">
          <el-tab-pane label="页面设置" name="page">
            <div class="property-form">
              <el-form label-position="top" size="small">
                <el-form-item label="页面宽度">
                  <el-select v-model="config.pageSettings.width" placeholder="选择宽度">
                    <el-option label="1200px (标准)" value="1200px" />
                    <el-option label="1400px (宽屏)" value="1400px" />
                    <el-option label="960px (窄屏)" value="960px" />
                    <el-option label="100% (流式)" value="100%" />
                  </el-select>
                </el-form-item>
                <el-form-item label="页面背景">
                  <el-color-picker v-model="config.pageSettings.backgroundColor" show-alpha />
                </el-form-item>
                <el-form-item label="内容背景">
                  <el-color-picker v-model="config.pageSettings.contentBackground" show-alpha />
                </el-form-item>
                <el-form-item label="页面内边距">
                  <el-input-number v-model="config.pageSettings.padding" :min="0" :max="100" />
                </el-form-item>
                <el-form-item label="组件间距">
                  <el-input-number v-model="config.pageSettings.gap" :min="0" :max="60" />
                </el-form-item>
                <el-form-item label="内容对齐">
                  <el-radio-group v-model="config.pageSettings.align">
                    <el-radio-button value="left">左对齐</el-radio-button>
                    <el-radio-button value="center">居中</el-radio-button>
                  </el-radio-group>
                </el-form-item>
              </el-form>
            </div>
          </el-tab-pane>
          <el-tab-pane label="组件属性" name="component">
        <div v-if="selectedComponent" class="property-form">
          <el-form label-position="top" size="small">
            <!-- 通用属性 -->
            <el-form-item label="背景颜色">
              <el-color-picker v-model="selectedComponent.style.backgroundColor" />
            </el-form-item>
            <el-form-item label="文字颜色">
              <el-color-picker v-model="selectedComponent.style.color" />
            </el-form-item>
            <el-form-item label="内边距">
              <el-input-number v-model="selectedComponent.style.padding" :min="0" :max="100" />
            </el-form-item>
            <el-form-item label="外边距">
              <el-input-number v-model="selectedComponent.style.margin" :min="0" :max="100" />
            </el-form-item>
            <el-form-item label="字体大小">
              <el-input-number v-model="selectedComponent.style.fontSize" :min="12" :max="72" />
            </el-form-item>
            <el-form-item label="圆角">
              <el-input-number v-model="selectedComponent.style.borderRadius" :min="0" :max="50" />
            </el-form-item>
            
            <!-- 组件特有属性 -->
            <template v-if="selectedComponent.type === 'banner'">
              <el-divider>Banner设置</el-divider>
              <el-form-item label="高度">
                <el-input-number v-model="selectedComponent.props.height" :min="100" :max="800" />
              </el-form-item>
              <el-form-item label="标题">
                <el-input v-model="selectedComponent.props.title" />
              </el-form-item>
              <el-form-item label="副标题">
                <el-input v-model="selectedComponent.props.subtitle" />
              </el-form-item>
            </template>
            
            <template v-if="selectedComponent.type === 'text'">
              <el-divider>文本设置</el-divider>
              <el-form-item label="内容">
                <el-input v-model="selectedComponent.props.content" type="textarea" :rows="4" />
              </el-form-item>
            </template>
            
            <template v-if="selectedComponent.type === 'api'">
              <el-divider>API设置</el-divider>
              
              <!-- 接口选择 -->
              <el-form-item label="预设接口">
                <el-select v-model="selectedComponent.props.apiUrl" placeholder="选择或自定义">
                  <el-option label="文章列表" value="/api/article" />
                  <el-option label="文档列表" value="/api/document" />
                  <el-option label="自定义" value="custom" />
                </el-select>
              </el-form-item>
              <el-form-item v-if="selectedComponent.props.apiUrl === 'custom'" label="自定义地址">
                <el-input v-model="selectedComponent.props.customUrl" placeholder="/api/xxx" />
              </el-form-item>
              
              <!-- 请求配置 -->
              <el-form-item label="请求方式">
                <el-radio-group v-model="selectedComponent.props.method" size="small">
                  <el-radio-button value="GET">GET</el-radio-button>
                  <el-radio-button value="POST">POST</el-radio-button>
                </el-radio-group>
              </el-form-item>
              <el-form-item label="显示数量">
                <el-input-number v-model="selectedComponent.props.limit" :min="1" :max="50" />
              </el-form-item>
              
              <el-divider>显示样式</el-divider>
              
              <!-- 布局样式 -->
              <el-form-item label="布局方式">
                <el-select v-model="selectedComponent.props.layout" placeholder="选择布局">
                  <el-option label="列表视图" value="list" />
                  <el-option label="卡片网格" value="grid" />
                  <el-option label="简洁列表" value="simple" />
                </el-select>
              </el-form-item>
              <el-form-item v-if="selectedComponent.props.layout === 'grid'" label="每行列数">
                <el-radio-group v-model="selectedComponent.props.columns" size="small">
                  <el-radio-button :value="2">2列</el-radio-button>
                  <el-radio-button :value="3">3列</el-radio-button>
                  <el-radio-button :value="4">4列</el-radio-button>
                </el-radio-group>
              </el-form-item>
              
              <!-- 显示元素 -->
              <el-form-item label="显示元素">
                <div class="checkbox-group">
                  <el-checkbox v-model="selectedComponent.props.showImage">显示图片</el-checkbox>
                  <el-checkbox v-model="selectedComponent.props.showDesc">显示描述</el-checkbox>
                  <el-checkbox v-model="selectedComponent.props.showTime">显示时间</el-checkbox>
                  <el-checkbox v-model="selectedComponent.props.showCategory">显示分类</el-checkbox>
                </div>
              </el-form-item>
              
              <el-divider>字段映射</el-divider>
              
              <!-- 字段配置 -->
              <el-form-item label="标题字段">
                <el-input v-model="selectedComponent.props.titleField" placeholder="title" />
              </el-form-item>
              <el-form-item v-if="selectedComponent.props.showDesc" label="描述字段">
                <el-input v-model="selectedComponent.props.descField" placeholder="description" />
              </el-form-item>
              <el-form-item v-if="selectedComponent.props.showImage" label="图片字段">
                <el-input v-model="selectedComponent.props.imageField" placeholder="cover_image" />
              </el-form-item>
              <el-form-item v-if="selectedComponent.props.showTime" label="时间字段">
                <el-input v-model="selectedComponent.props.timeField" placeholder="created_at" />
              </el-form-item>
              
              <el-divider>交互设置</el-divider>
              
              <!-- 链接配置 -->
              <el-form-item label="详情链接">
                <el-input v-model="selectedComponent.props.detailUrl" placeholder="/article/{id}">
                  <template #append>
                    <el-tooltip content="使用 {id} 作为动态参数">
                      <el-icon><QuestionFilled /></el-icon>
                    </el-tooltip>
                  </template>
                </el-input>
              </el-form-item>
              <el-form-item label="链接打开方式">
                <el-radio-group v-model="selectedComponent.props.linkTarget" size="small">
                  <el-radio-button value="_self">当前页</el-radio-button>
                  <el-radio-button value="_blank">新窗口</el-radio-button>
                </el-radio-group>
              </el-form-item>
              
              <!-- 加载更多 -->
              <el-form-item label="加载更多">
                <el-switch v-model="selectedComponent.props.showMore" />
              </el-form-item>
              <el-form-item v-if="selectedComponent.props.showMore" label="更多链接">
                <el-input v-model="selectedComponent.props.moreUrl" placeholder="/articles" />
              </el-form-item>
              
              <!-- 空状态 -->
              <el-form-item label="空数据提示">
                <el-input v-model="selectedComponent.props.emptyText" placeholder="暂无数据" />
              </el-form-item>
            </template>
            
            <template v-if="selectedComponent.type === 'image'">
              <el-divider>图片设置</el-divider>
              <el-form-item label="图片地址">
                <el-input v-model="selectedComponent.props.src" placeholder="图片URL" />
              </el-form-item>
              <el-form-item label="宽度">
                <el-input v-model="selectedComponent.props.width" placeholder="100% 或 300px" />
              </el-form-item>
            </template>
            
            <template v-if="selectedComponent.type === 'button'">
              <el-divider>按钮设置</el-divider>
              <el-form-item label="按钮文字">
                <el-input v-model="selectedComponent.props.text" />
              </el-form-item>
              <el-form-item label="链接地址">
                <el-input v-model="selectedComponent.props.link" />
              </el-form-item>
            </template>
          </el-form>
        </div>
        <div v-else class="property-empty">
          请选择一个组件进行编辑
        </div>
          </el-tab-pane>
        </el-tabs>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, h } from 'vue'
import { useRoute } from 'vue-router'
import { ElMessage } from 'element-plus'
import draggable from 'vuedraggable'
import { getPageConfigDetail, updatePageConfig } from '@/api/pageConfig'

const route = useRoute()
const pageConfig = ref(null)
const saving = ref(false)
const selectedIndex = ref(-1)
const propertyTab = ref('page')

const config = reactive({
  components: [],
  pageSettings: {
    width: '1200px',
    backgroundColor: '',
    contentBackground: '',
    padding: 20,
    gap: 20,
    align: 'center'
  }
})

const componentTypes = [
  { type: 'banner', name: 'Banner横幅', icon: 'Picture' },
  { type: 'text', name: '文本块', icon: 'Document' },
  { type: 'image', name: '图片', icon: 'PictureFilled' },
  { type: 'button', name: '按钮', icon: 'Pointer' },
  { type: 'api', name: 'API数据', icon: 'Connection' },
  { type: 'divider', name: '分割线', icon: 'Minus' }
]

const selectedComponent = computed(() => {
  if (selectedIndex.value >= 0 && selectedIndex.value < config.components.length) {
    return config.components[selectedIndex.value]
  }
  return null
})

function createComponent(type) {
  const base = {
    id: Date.now(),
    type,
    style: {
      backgroundColor: '',
      color: '#303133',
      padding: 16,
      margin: 0,
      fontSize: 14,
      borderRadius: 0
    },
    props: {}
  }
  
  switch (type) {
    case 'banner':
      base.props = { height: 300, title: '欢迎访问', subtitle: '这是副标题' }
      base.style.backgroundColor = '#409EFF'
      base.style.color = '#ffffff'
      break
    case 'text':
      base.props = { content: '这是一段文本内容' }
      break
    case 'image':
      base.props = { src: '', width: '100%' }
      break
    case 'button':
      base.props = { text: '点击按钮', link: '' }
      base.style.backgroundColor = '#409EFF'
      base.style.color = '#ffffff'
      break
    case 'api':
      base.props = {
        apiUrl: '/api/article',
        customUrl: '',
        method: 'GET',
        limit: 8,
        layout: 'list',
        columns: 3,
        showImage: true,
        showDesc: true,
        showTime: true,
        showCategory: false,
        titleField: 'title',
        descField: 'description',
        imageField: 'cover_image',
        timeField: 'created_at',
        detailUrl: '/article/{id}',
        linkTarget: '_self',
        showMore: false,
        moreUrl: '/articles',
        emptyText: '暂无数据'
      }
      break
    case 'divider':
      base.style.padding = 8
      break
  }
  
  return base
}

function handleDragStart(e, comp) {
  e.dataTransfer.setData('componentType', comp.type)
}

function handleDrop(e) {
  const type = e.dataTransfer.getData('componentType')
  if (type) {
    const newComp = createComponent(type)
    config.components.push(newComp)
    selectedIndex.value = config.components.length - 1
  }
}

function selectComponent(index) {
  selectedIndex.value = index
  propertyTab.value = 'component'
}

function removeComponent(index) {
  config.components.splice(index, 1)
  if (selectedIndex.value >= config.components.length) {
    selectedIndex.value = config.components.length - 1
  }
}

function getComponentStyle(comp) {
  const s = comp.style
  return {
    backgroundColor: s.backgroundColor || 'transparent',
    color: s.color,
    padding: `${s.padding}px`,
    margin: `${s.margin}px`,
    fontSize: `${s.fontSize}px`,
    borderRadius: `${s.borderRadius}px`
  }
}

function getPreviewComponent(type) {
  const previews = {
    banner: {
      render() {
        return h('div', { style: { textAlign: 'center', padding: '40px 0' } }, [
          h('h1', { style: { margin: 0 } }, this.config.props.title),
          h('p', { style: { margin: '8px 0 0' } }, this.config.props.subtitle)
        ])
      },
      props: ['config']
    },
    text: {
      render() {
        return h('p', { style: { margin: 0 } }, this.config.props.content)
      },
      props: ['config']
    },
    image: {
      render() {
        return h('div', { style: { textAlign: 'center' } }, [
          this.config.props.src
            ? h('img', { src: this.config.props.src, style: { maxWidth: '100%' } })
            : h('div', { style: { padding: '40px', background: '#f5f7fa', color: '#909399' } }, '图片占位')
        ])
      },
      props: ['config']
    },
    button: {
      render() {
        return h('div', { style: { textAlign: 'center' } }, [
          h('button', {
            style: {
              padding: '10px 24px',
              border: 'none',
              borderRadius: '4px',
              cursor: 'pointer',
              background: 'inherit',
              color: 'inherit'
            }
          }, this.config.props.text)
        ])
      },
      props: ['config']
    },
    api: {
      render() {
        const props = this.config.props
        const apiUrl = props.apiUrl === 'custom' ? props.customUrl : props.apiUrl
        const layoutText = { list: '列表', grid: '卡片网格', simple: '简洁列表' }[props.layout] || '列表'
        
        // 显示元素标签
        const tags = []
        if (props.showImage) tags.push('图片')
        if (props.showDesc) tags.push('描述')
        if (props.showTime) tags.push('时间')
        if (props.showCategory) tags.push('分类')
        
        return h('div', { style: { padding: '16px', background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', borderRadius: '8px', color: '#fff' } }, [
          h('div', { style: { display: 'flex', alignItems: 'center', gap: '8px', marginBottom: '12px' } }, [
            h('span', { style: { padding: '2px 8px', background: 'rgba(255,255,255,0.2)', borderRadius: '4px', fontSize: '12px' } }, props.method || 'GET'),
            h('span', { style: { fontSize: '14px', fontWeight: '500' } }, apiUrl || '未配置接口')
          ]),
          h('div', { style: { display: 'flex', gap: '16px', fontSize: '12px', opacity: 0.9 } }, [
            h('span', `布局: ${layoutText}`),
            h('span', `数量: ${props.limit}`),
            props.layout === 'grid' ? h('span', `${props.columns}列`) : null
          ]),
          tags.length > 0 ? h('div', { style: { marginTop: '8px', display: 'flex', gap: '4px', flexWrap: 'wrap' } }, 
            tags.map(tag => h('span', { style: { padding: '2px 6px', background: 'rgba(255,255,255,0.15)', borderRadius: '3px', fontSize: '11px' } }, tag))
          ) : null,
          props.showMore ? h('div', { style: { marginTop: '8px', fontSize: '11px', opacity: 0.8 } }, `查看更多 → ${props.moreUrl}`) : null
        ])
      },
      props: ['config']
    },
    divider: {
      render() {
        return h('hr', { style: { border: 'none', borderTop: '1px solid #dcdfe6', margin: 0 } })
      },
      props: ['config']
    }
  }
  return previews[type] || { render: () => h('div', '未知组件'), props: ['config'] }
}

async function fetchDetail() {
  const res = await getPageConfigDetail(route.params.id)
  pageConfig.value = res.data
  if (res.data.config) {
    if (res.data.config.components) {
      config.components = res.data.config.components
    }
    if (res.data.config.pageSettings) {
      Object.assign(config.pageSettings, res.data.config.pageSettings)
    }
  }
}

async function handleSave() {
  saving.value = true
  try {
    await updatePageConfig(route.params.id, {
      page_name: pageConfig.value.page_name,
      config: { 
        components: config.components,
        pageSettings: config.pageSettings
      },
      status: pageConfig.value.status
    })
    ElMessage.success('保存成功')
  } catch (e) {
    // 错误已在拦截器中处理
  } finally {
    saving.value = false
  }
}

onMounted(() => {
  fetchDetail()
})
</script>

<style lang="scss" scoped>
.page-designer {
  height: 100vh;
  display: flex;
  flex-direction: column;
  background: #f5f7fa;
}

.designer-header {
  height: 56px;
  background: #fff;
  border-bottom: 1px solid #dcdfe6;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 16px;
  
  .header-left {
    display: flex;
    align-items: center;
    gap: 16px;
    
    .page-name {
      font-size: 16px;
      font-weight: 500;
    }
  }
}

.designer-body {
  flex: 1;
  display: flex;
  overflow: hidden;
}

.component-panel {
  width: 200px;
  background: #fff;
  border-right: 1px solid #dcdfe6;
  padding: 16px;
  overflow-y: auto;
  
  h3 {
    font-size: 14px;
    margin-bottom: 16px;
    color: #303133;
  }
  
  .component-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  
  .component-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px;
    background: #f5f7fa;
    border-radius: 4px;
    cursor: grab;
    transition: all 0.2s;
    
    &:hover {
      background: #e6f0ff;
      color: #409eff;
    }
    
    span {
      font-size: 13px;
    }
  }
}

.canvas-panel {
  flex: 1;
  padding: 24px;
  overflow-y: auto;
  
  .canvas {
    max-width: 900px;
    margin: 0 auto;
    min-height: 600px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
    padding: 16px;
  }
  
  .canvas-empty {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #909399;
    border: 2px dashed #dcdfe6;
    border-radius: 4px;
  }
  
  .canvas-item {
    position: relative;
    border: 2px solid transparent;
    border-radius: 4px;
    margin-bottom: 8px;
    transition: all 0.2s;
    
    &:hover {
      border-color: #c0c4cc;
    }
    
    &.active {
      border-color: #409eff;
    }
    
    .drag-handle {
      position: absolute;
      left: -24px;
      top: 50%;
      transform: translateY(-50%);
      cursor: grab;
      color: #909399;
      opacity: 0;
      transition: opacity 0.2s;
    }
    
    &:hover .drag-handle {
      opacity: 1;
    }
    
    .component-actions {
      position: absolute;
      right: 4px;
      top: 4px;
      opacity: 0;
      transition: opacity 0.2s;
    }
    
    &:hover .component-actions {
      opacity: 1;
    }
  }
  
  .ghost {
    opacity: 0.5;
    background: #e6f0ff;
  }
}

.property-panel {
  width: 280px;
  background: #fff;
  border-left: 1px solid #dcdfe6;
  padding: 16px;
  overflow-y: auto;
  
  h3 {
    font-size: 14px;
    margin-bottom: 16px;
    color: #303133;
  }
  
  .property-empty {
    color: #909399;
    text-align: center;
    padding: 40px 0;
  }
  
  .property-form {
    :deep(.el-form-item) {
      margin-bottom: 12px;
    }
    
    :deep(.el-form-item__label) {
      font-size: 12px;
      color: #606266;
    }
    
    :deep(.el-divider) {
      margin: 16px 0 12px;
      
      .el-divider__text {
        font-size: 12px;
        color: #909399;
        background: #fff;
        padding: 0 8px;
      }
    }
    
    :deep(.el-radio-group) {
      width: 100%;
      
      .el-radio-button {
        flex: 1;
        
        .el-radio-button__inner {
          width: 100%;
          padding: 8px 0;
        }
      }
    }
    
    .checkbox-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      
      :deep(.el-checkbox) {
        margin-right: 0;
        
        .el-checkbox__label {
          font-size: 12px;
        }
      }
    }
  }
}
</style>
