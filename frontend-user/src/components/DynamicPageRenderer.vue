<template>
  <div class="dynamic-page" v-if="components.length" :style="pageStyle">
    <div class="dynamic-page-inner" :style="innerStyle">
      <component
        v-for="(comp, index) in components"
        :key="comp.id || index"
        :is="getRenderer(comp.type)"
        :config="comp"
        :style="getComponentStyle(comp)"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, h } from 'vue'
import { RouterLink } from 'vue-router'

const props = defineProps({
  components: {
    type: Array,
    default: () => []
  },
  pageSettings: {
    type: Object,
    default: () => ({})
  }
})

// 页面整体样式
const pageStyle = computed(() => {
  const s = props.pageSettings
  return {
    backgroundColor: s.backgroundColor || 'transparent',
    padding: s.padding ? `${s.padding}px 0` : undefined
  }
})

// 内容区域样式
const innerStyle = computed(() => {
  const s = props.pageSettings
  return {
    maxWidth: s.width || '1200px',
    margin: s.align === 'center' ? '0 auto' : '0',
    backgroundColor: s.contentBackground || 'transparent',
    display: 'flex',
    flexDirection: 'column',
    gap: s.gap ? `${s.gap}px` : '20px',
    padding: '0 20px'
  }
})

// 获取组件样式
function getComponentStyle(comp) {
  const s = comp.style || {}
  return {
    backgroundColor: s.backgroundColor || 'transparent',
    color: s.color || 'inherit',
    padding: s.padding ? `${s.padding}px` : undefined,
    margin: s.margin ? `${s.margin}px` : undefined,
    fontSize: s.fontSize ? `${s.fontSize}px` : undefined,
    borderRadius: s.borderRadius ? `${s.borderRadius}px` : undefined
  }
}

// Banner组件渲染器
const BannerRenderer = {
  props: ['config'],
  setup(props) {
    return () => {
      const p = props.config.props || {}
      return h('div', {
        class: 'renderer-banner',
        style: {
          minHeight: `${p.height || 300}px`,
          display: 'flex',
          flexDirection: 'column',
          alignItems: 'center',
          justifyContent: 'center',
          textAlign: 'center',
          padding: '40px 20px'
        }
      }, [
        p.title && h('h1', {
          style: {
            fontSize: '42px',
            fontWeight: '800',
            margin: '0 0 16px',
            letterSpacing: '-0.02em'
          }
        }, p.title),
        p.subtitle && h('p', {
          style: {
            fontSize: '18px',
            opacity: 0.85,
            margin: 0,
            maxWidth: '600px'
          }
        }, p.subtitle)
      ])
    }
  }
}

// 文本组件渲染器
const TextRenderer = {
  props: ['config'],
  setup(props) {
    return () => {
      const p = props.config.props || {}
      return h('div', { class: 'renderer-text' }, [
        h('p', { style: { margin: 0, lineHeight: 1.7 } }, p.content || '')
      ])
    }
  }
}

// 图片组件渲染器
const ImageRenderer = {
  props: ['config'],
  setup(props) {
    return () => {
      const p = props.config.props || {}
      if (!p.src) {
        return h('div', {
          class: 'renderer-image-placeholder',
          style: {
            padding: '60px',
            textAlign: 'center',
            background: '#f5f7fa',
            color: '#909399',
            borderRadius: '8px'
          }
        }, '图片占位')
      }
      return h('div', { class: 'renderer-image', style: { textAlign: 'center' } }, [
        h('img', {
          src: p.src,
          style: {
            maxWidth: '100%',
            width: p.width || 'auto',
            borderRadius: '8px'
          }
        })
      ])
    }
  }
}

// 按钮组件渲染器
const ButtonRenderer = {
  props: ['config'],
  setup(props) {
    return () => {
      const p = props.config.props || {}
      const s = props.config.style || {}
      
      const buttonStyle = {
        display: 'inline-flex',
        alignItems: 'center',
        justifyContent: 'center',
        padding: '12px 28px',
        fontSize: '15px',
        fontWeight: '600',
        borderRadius: '8px',
        textDecoration: 'none',
        cursor: 'pointer',
        border: 'none',
        background: s.backgroundColor || '#6366f1',
        color: s.color || '#fff',
        transition: 'all 0.2s'
      }
      
      const content = p.text || '按钮'
      
      if (p.link) {
        // 内部链接使用 RouterLink，外部链接使用 a 标签
        if (p.link.startsWith('/')) {
          return h('div', { style: { textAlign: 'center' } }, [
            h(RouterLink, { to: p.link, style: buttonStyle }, () => content)
          ])
        }
        return h('div', { style: { textAlign: 'center' } }, [
          h('a', {
            href: p.link,
            target: '_blank',
            rel: 'noopener noreferrer',
            style: buttonStyle
          }, content)
        ])
      }
      
      return h('div', { style: { textAlign: 'center' } }, [
        h('button', { style: buttonStyle }, content)
      ])
    }
  }
}

// 分割线组件渲染器
const DividerRenderer = {
  props: ['config'],
  setup() {
    return () => h('hr', {
      class: 'renderer-divider',
      style: {
        border: 'none',
        borderTop: '1px solid #e5e7eb',
        margin: '16px 0'
      }
    })
  }
}

// API数据组件渲染器
const ApiRenderer = {
  props: ['config'],
  async setup(props) {
    const { ref, onMounted } = await import('vue')
    
    const data = ref([])
    const loading = ref(true)
    const error = ref(null)
    
    const p = props.config.props || {}
    
    onMounted(async () => {
      try {
        const apiUrl = p.apiUrl === 'custom' ? p.customUrl : p.apiUrl
        if (!apiUrl) {
          error.value = '未配置接口地址'
          loading.value = false
          return
        }
        
        const response = await fetch(`/api${apiUrl}?page=1&page_size=${p.limit || 8}`)
        const result = await response.json()
        
        if (result.code === 0) {
          data.value = result.data?.list || result.data || []
        } else {
          error.value = result.msg || '加载失败'
        }
      } catch (e) {
        error.value = '网络错误'
        console.error('API加载失败:', e)
      } finally {
        loading.value = false
      }
    })
    
    return () => {
      if (loading.value) {
        return h('div', {
          class: 'renderer-api-loading',
          style: {
            padding: '40px',
            textAlign: 'center',
            color: '#909399'
          }
        }, '加载中...')
      }
      
      if (error.value) {
        return h('div', {
          class: 'renderer-api-error',
          style: {
            padding: '40px',
            textAlign: 'center',
            color: '#f56c6c',
            background: '#fef0f0',
            borderRadius: '8px'
          }
        }, error.value)
      }
      
      if (!data.value.length) {
        return h('div', {
          class: 'renderer-api-empty',
          style: {
            padding: '40px',
            textAlign: 'center',
            color: '#909399',
            background: '#f5f7fa',
            borderRadius: '8px'
          }
        }, p.emptyText || '暂无数据')
      }
      
      const layout = p.layout || 'list'
      const titleField = p.titleField || 'title'
      const descField = p.descField || 'description'
      const imageField = p.imageField || 'cover_image'
      const timeField = p.timeField || 'created_at'
      
      // 根据布局方式渲染
      if (layout === 'grid') {
        const columns = p.columns || 3
        return h('div', {
          class: 'renderer-api-grid',
          style: {
            display: 'grid',
            gridTemplateColumns: `repeat(${columns}, 1fr)`,
            gap: '20px'
          }
        }, data.value.map(item => renderGridItem(item, p, titleField, descField, imageField, timeField)))
      }
      
      if (layout === 'simple') {
        return h('div', { class: 'renderer-api-simple' },
          data.value.map(item => renderSimpleItem(item, p, titleField, timeField))
        )
      }
      
      // 默认列表布局
      return h('div', { class: 'renderer-api-list' },
        data.value.map(item => renderListItem(item, p, titleField, descField, imageField, timeField))
      )
    }
  }
}

// 渲染列表项
function renderListItem(item, p, titleField, descField, imageField, timeField) {
  const detailUrl = p.detailUrl ? p.detailUrl.replace('{id}', item.id) : null
  const target = p.linkTarget || '_self'
  
  const content = [
    p.showImage && item[imageField] && h('div', {
      class: 'list-item-image',
      style: {
        width: '160px',
        height: '100px',
        borderRadius: '8px',
        overflow: 'hidden',
        flexShrink: 0,
        background: '#f5f7fa'
      }
    }, [
      h('img', {
        src: item[imageField],
        style: { width: '100%', height: '100%', objectFit: 'cover' }
      })
    ]),
    h('div', { class: 'list-item-content', style: { flex: 1, minWidth: 0 } }, [
      h('h3', {
        style: {
          fontSize: '16px',
          fontWeight: '600',
          color: '#1f2937',
          margin: '0 0 8px',
          overflow: 'hidden',
          textOverflow: 'ellipsis',
          whiteSpace: 'nowrap'
        }
      }, detailUrl
        ? h(target === '_blank' ? 'a' : RouterLink, {
            [target === '_blank' ? 'href' : 'to']: detailUrl,
            target: target === '_blank' ? '_blank' : undefined,
            style: { color: 'inherit', textDecoration: 'none' }
          }, () => item[titleField] || '无标题')
        : (item[titleField] || '无标题')
      ),
      p.showDesc && item[descField] && h('p', {
        style: {
          fontSize: '14px',
          color: '#6b7280',
          margin: '0 0 8px',
          lineHeight: 1.5,
          overflow: 'hidden',
          textOverflow: 'ellipsis',
          display: '-webkit-box',
          WebkitLineClamp: 2,
          WebkitBoxOrient: 'vertical'
        }
      }, item[descField]),
      p.showTime && item[timeField] && h('span', {
        style: {
          fontSize: '12px',
          color: '#9ca3af'
        }
      }, item[timeField]?.split(' ')[0])
    ])
  ].filter(Boolean)
  
  return h('div', {
    class: 'list-item',
    style: {
      display: 'flex',
      gap: '16px',
      padding: '16px',
      background: '#fff',
      borderRadius: '12px',
      marginBottom: '12px',
      border: '1px solid #e5e7eb',
      transition: 'all 0.2s'
    }
  }, content)
}

// 渲染网格项
function renderGridItem(item, p, titleField, descField, imageField, timeField) {
  const detailUrl = p.detailUrl ? p.detailUrl.replace('{id}', item.id) : null
  const target = p.linkTarget || '_self'
  
  return h('div', {
    class: 'grid-item',
    style: {
      background: '#fff',
      borderRadius: '12px',
      overflow: 'hidden',
      border: '1px solid #e5e7eb',
      transition: 'all 0.2s'
    }
  }, [
    p.showImage && h('div', {
      class: 'grid-item-image',
      style: {
        height: '140px',
        background: item[imageField] ? `url(${item[imageField]}) center/cover` : 'linear-gradient(135deg, #667eea, #764ba2)'
      }
    }),
    h('div', { style: { padding: '16px' } }, [
      h('h3', {
        style: {
          fontSize: '15px',
          fontWeight: '600',
          color: '#1f2937',
          margin: '0 0 8px',
          overflow: 'hidden',
          textOverflow: 'ellipsis',
          whiteSpace: 'nowrap'
        }
      }, detailUrl
        ? h(target === '_blank' ? 'a' : RouterLink, {
            [target === '_blank' ? 'href' : 'to']: detailUrl,
            target: target === '_blank' ? '_blank' : undefined,
            style: { color: 'inherit', textDecoration: 'none' }
          }, () => item[titleField] || '无标题')
        : (item[titleField] || '无标题')
      ),
      p.showDesc && item[descField] && h('p', {
        style: {
          fontSize: '13px',
          color: '#6b7280',
          margin: 0,
          lineHeight: 1.5,
          overflow: 'hidden',
          textOverflow: 'ellipsis',
          display: '-webkit-box',
          WebkitLineClamp: 2,
          WebkitBoxOrient: 'vertical'
        }
      }, item[descField]),
      p.showTime && item[timeField] && h('span', {
        style: {
          display: 'block',
          marginTop: '8px',
          fontSize: '12px',
          color: '#9ca3af'
        }
      }, item[timeField]?.split(' ')[0])
    ])
  ])
}

// 渲染简洁列表项
function renderSimpleItem(item, p, titleField, timeField) {
  const detailUrl = p.detailUrl ? p.detailUrl.replace('{id}', item.id) : null
  const target = p.linkTarget || '_self'
  
  return h('div', {
    class: 'simple-item',
    style: {
      display: 'flex',
      justifyContent: 'space-between',
      alignItems: 'center',
      padding: '12px 0',
      borderBottom: '1px solid #f3f4f6'
    }
  }, [
    h('span', {
      style: {
        fontSize: '14px',
        color: '#374151',
        overflow: 'hidden',
        textOverflow: 'ellipsis',
        whiteSpace: 'nowrap',
        flex: 1,
        marginRight: '16px'
      }
    }, detailUrl
      ? h(target === '_blank' ? 'a' : RouterLink, {
          [target === '_blank' ? 'href' : 'to']: detailUrl,
          target: target === '_blank' ? '_blank' : undefined,
          style: { color: 'inherit', textDecoration: 'none' }
        }, () => item[titleField] || '无标题')
      : (item[titleField] || '无标题')
    ),
    p.showTime && item[timeField] && h('span', {
      style: {
        fontSize: '12px',
        color: '#9ca3af',
        flexShrink: 0
      }
    }, item[timeField]?.split(' ')[0])
  ])
}

// 获取渲染器
function getRenderer(type) {
  const renderers = {
    banner: BannerRenderer,
    text: TextRenderer,
    image: ImageRenderer,
    button: ButtonRenderer,
    divider: DividerRenderer,
    api: ApiRenderer
  }
  return renderers[type] || TextRenderer
}
</script>

<style scoped>
.dynamic-page {
  max-width: 1200px;
  margin: 0 auto;
}

.list-item:hover,
.grid-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
</style>
