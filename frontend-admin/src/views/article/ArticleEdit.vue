<template>
  <div class="article-edit">
    <div class="page-card">
      <div class="page-header">
        <h2 class="page-title">{{ isEdit ? '编辑文章' : '发布文章' }}</h2>
        <el-button @click="$router.back()">返回</el-button>
      </div>
      
      <el-form
        ref="formRef"
        :model="form"
        :rules="rules"
        label-width="100px"
        v-loading="loading"
      >
        <el-form-item label="文章标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入文章标题" maxlength="200" show-word-limit />
        </el-form-item>
        
        <el-form-item label="所属分类" prop="category_id">
          <el-select v-model="form.category_id" placeholder="请选择分类" style="width: 100%">
            <el-option
              v-for="item in categories"
              :key="item.id"
              :label="item.name"
              :value="item.id"
            />
          </el-select>
        </el-form-item>
        
        <el-form-item label="封面图">
          <el-upload
            class="cover-uploader"
            :show-file-list="false"
            :http-request="handleUpload"
            accept="image/*"
          >
            <img v-if="form.cover" :src="form.cover" class="cover-image" />
            <el-icon v-else class="cover-icon"><Plus /></el-icon>
          </el-upload>
        </el-form-item>
        
        <el-form-item label="关键词">
          <el-input v-model="form.keywords" placeholder="多个关键词用逗号分隔" maxlength="200" />
        </el-form-item>
        
        <el-form-item label="描述">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="文章描述" maxlength="500" show-word-limit />
        </el-form-item>
        
        <el-form-item label="文章内容" prop="content">
          <div class="editor-wrapper">
            <QuillEditor
              v-model:content="form.content"
              contentType="html"
              theme="snow"
              :toolbar="toolbarOptions"
              placeholder="请输入文章内容..."
            />
          </div>
        </el-form-item>
        
        <el-form-item label="排序">
          <el-input-number v-model="form.sort" :min="0" :max="9999" />
        </el-form-item>
        
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio :label="1">发布</el-radio>
            <el-radio :label="0">草稿</el-radio>
          </el-radio-group>
        </el-form-item>
        
        <el-form-item>
          <el-button type="primary" :loading="submitting" @click="handleSubmit">保存</el-button>
          <el-button @click="$router.back()">取消</el-button>
        </el-form-item>
      </el-form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import { getArticleDetail, createArticle, updateArticle, getCategoryList } from '@/api/article'
import { uploadImage } from '@/api/upload'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => !!route.params.id)
const formRef = ref(null)
const loading = ref(false)
const submitting = ref(false)
const categories = ref([])

const form = reactive({
  title: '',
  category_id: '',
  cover: '',
  keywords: '',
  description: '',
  content: '',
  sort: 0,
  status: 1
})

const rules = {
  title: [{ required: true, message: '请输入文章标题', trigger: 'blur' }],
  category_id: [{ required: true, message: '请选择分类', trigger: 'change' }],
  content: [{ required: true, message: '请输入文章内容', trigger: 'blur' }]
}

// 富文本编辑器工具栏配置（简化版）
const toolbarOptions = [
  [{ 'header': [1, 2, 3, false] }],
  ['bold', 'italic', 'underline'],
  [{ 'list': 'ordered'}, { 'list': 'bullet' }],
  ['link', 'image'],
  ['clean']
]

async function fetchDetail() {
  if (!isEdit.value) return
  loading.value = true
  try {
    const res = await getArticleDetail(route.params.id)
    Object.assign(form, res.data)
  } finally {
    loading.value = false
  }
}

async function fetchCategories() {
  const res = await getCategoryList()
  categories.value = res.data
}

async function handleUpload({ file }) {
  try {
    const res = await uploadImage(file)
    form.cover = res.data.url
    ElMessage.success('上传成功')
  } catch (e) {
    // 错误已处理
  }
}

async function handleSubmit() {
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  
  submitting.value = true
  try {
    if (isEdit.value) {
      await updateArticle(route.params.id, form)
    } else {
      await createArticle(form)
    }
    ElMessage.success('保存成功')
    router.back()
  } finally {
    submitting.value = false
  }
}

onMounted(() => {
  fetchCategories()
  fetchDetail()
})
</script>

<style lang="scss" scoped>
.cover-uploader {
  :deep(.el-upload) {
    border: 1px dashed #dcdfe6;
    border-radius: 8px;
    cursor: pointer;
    overflow: hidden;
    width: 200px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    
    &:hover {
      border-color: #409eff;
    }
  }
  
  .cover-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  
  .cover-icon {
    font-size: 32px;
    color: #909399;
  }
}

// 富文本编辑器优化样式
.editor-wrapper {
  width: 100%;
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid var(--gray-200);
  background: white;
  transition: all 0.2s ease;
  
  &:hover {
    border-color: var(--gray-300);
  }
  
  &:focus-within {
    border-color: var(--primary-500);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
  }
  
  :deep(.ql-toolbar) {
    border: none !important;
    border-bottom: 1px solid var(--gray-100) !important;
    background: linear-gradient(180deg, var(--gray-50), #fff);
    padding: 12px 16px;
    
    .ql-formats {
      margin-right: 12px;
      
      &::after {
        content: '';
        display: inline-block;
        width: 1px;
        height: 24px;
        background: var(--gray-200);
        margin-left: 12px;
        vertical-align: middle;
      }
      
      &:last-child::after {
        display: none;
      }
    }
    
    button {
      width: 32px;
      height: 32px;
      border-radius: 6px;
      transition: all 0.15s ease;
      
      &:hover {
        background: var(--primary-50);
        color: var(--primary-600);
      }
      
      &.ql-active {
        background: var(--primary-100);
        color: var(--primary-600);
      }
    }
    
    .ql-picker {
      height: 32px;
      
      .ql-picker-label {
        border-radius: 6px;
        padding: 4px 8px;
        border: 1px solid transparent;
        
        &:hover {
          background: var(--primary-50);
          color: var(--primary-600);
        }
      }
      
      &.ql-expanded .ql-picker-label {
        border-color: var(--primary-300);
        background: var(--primary-50);
      }
      
      .ql-picker-options {
        border-radius: 8px;
        border: 1px solid var(--gray-200);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        padding: 8px;
        
        .ql-picker-item {
          border-radius: 4px;
          padding: 6px 12px;
          
          &:hover {
            background: var(--primary-50);
            color: var(--primary-600);
          }
        }
      }
    }
  }
  
  :deep(.ql-container) {
    border: none !important;
    font-size: 15px;
    
    .ql-editor {
      min-height: 350px;
      padding: 20px 24px;
      line-height: 1.8;
      color: var(--gray-800);
      
      &.ql-blank::before {
        font-style: normal;
        color: var(--gray-400);
        left: 24px;
      }
      
      h1, h2, h3, h4, h5, h6 {
        color: var(--gray-900);
        font-weight: 600;
        margin-bottom: 12px;
      }
      
      p {
        margin-bottom: 12px;
      }
      
      blockquote {
        border-left: 4px solid var(--primary-400);
        background: var(--primary-50);
        padding: 12px 20px;
        margin: 16px 0;
        border-radius: 0 8px 8px 0;
        color: var(--gray-700);
      }
      
      pre.ql-syntax {
        background: var(--gray-900);
        color: #e5e7eb;
        border-radius: 8px;
        padding: 16px 20px;
        font-family: 'SF Mono', Monaco, Consolas, monospace;
        font-size: 14px;
        overflow-x: auto;
      }
      
      ul, ol {
        padding-left: 24px;
        margin-bottom: 12px;
      }
      
      a {
        color: var(--primary-600);
        text-decoration: underline;
      }
      
      img {
        max-width: 100%;
        border-radius: 8px;
        margin: 16px 0;
      }
    }
  }
}
</style>
