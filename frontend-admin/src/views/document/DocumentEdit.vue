<template>
  <div class="document-edit">
    <div class="page-card">
      <div class="page-header">
        <h2 class="page-title">{{ isEdit ? '编辑文档' : '添加文档' }}</h2>
        <el-button @click="$router.back()">返回</el-button>
      </div>
      
      <el-form
        ref="formRef"
        :model="form"
        :rules="rules"
        label-width="100px"
        v-loading="loading"
      >
        <el-form-item label="文档标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入文档标题" maxlength="200" show-word-limit />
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
        
        <el-form-item label="父级文档">
          <el-select v-model="form.parent_id" placeholder="无父级" clearable style="width: 100%">
            <el-option
              v-for="item in parentDocs"
              :key="item.id"
              :label="item.title"
              :value="item.id"
            />
          </el-select>
        </el-form-item>
        
        <el-form-item label="附件上传">
          <div class="upload-section">
            <el-upload
              class="file-uploader"
              :action="uploadUrl"
              :headers="uploadHeaders"
              :on-success="handleUploadSuccess"
              :on-error="handleUploadError"
              :before-upload="beforeUpload"
              :show-file-list="false"
              accept=".pdf,.doc,.docx,.md,.txt"
            >
              <el-button type="primary" plain>
                <el-icon><Upload /></el-icon>
                上传文档文件
              </el-button>
            </el-upload>
            <div v-if="form.attachment" class="attachment-info">
              <el-icon><Document /></el-icon>
              <span class="file-name">{{ form.attachment_name || '已上传文件' }}</span>
              <el-button type="danger" link size="small" @click="removeAttachment">删除</el-button>
            </div>
            <div class="upload-tip">支持上传 PDF、Word、Markdown、TXT 等文档文件（最大 20MB）</div>
          </div>
        </el-form-item>
        
        <el-form-item label="文档内容">
          <div class="editor-wrapper">
            <QuillEditor
              v-model:content="form.content"
              contentType="html"
              theme="snow"
              :toolbar="toolbarOptions"
              placeholder="请输入文档内容（可选，上传附件时可留空）..."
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
import { ref, reactive, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { Upload, Document } from '@element-plus/icons-vue'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import { getDocumentDetail, getDocumentList, createDocument, updateDocument, getCategoryList } from '@/api/document'
import { useUserStore } from '@/stores/user'

const route = useRoute()
const router = useRouter()
const userStore = useUserStore()

const isEdit = computed(() => !!route.params.id)
const formRef = ref(null)
const loading = ref(false)
const submitting = ref(false)
const categories = ref([])
const parentDocs = ref([])

// 上传配置
const uploadUrl = '/api/admin/upload/file'
const uploadHeaders = computed(() => ({
  Authorization: `Bearer ${userStore.token}`
}))

const form = reactive({
  title: '',
  category_id: '',
  parent_id: 0,
  content: '',
  attachment: '',
  attachment_name: '',
  sort: 0,
  status: 1
})

const rules = {
  title: [{ required: true, message: '请输入文档标题', trigger: 'blur' }],
  category_id: [{ required: true, message: '请选择分类', trigger: 'change' }]
}

// 文件上传
function beforeUpload(file) {
  const allowTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/markdown', 'text/plain']
  const isAllowed = allowTypes.includes(file.type) || file.name.endsWith('.md')
  if (!isAllowed) {
    ElMessage.error('只支持上传 PDF、Word、Markdown、TXT 文件')
    return false
  }
  const isLt20M = file.size / 1024 / 1024 < 20
  if (!isLt20M) {
    ElMessage.error('文件大小不能超过 20MB')
    return false
  }
  return true
}

function handleUploadSuccess(response) {
  if (response.code === 0) {
    form.attachment = response.data.url
    form.attachment_name = response.data.name
    ElMessage.success('文件上传成功')
  } else {
    ElMessage.error(response.msg || '上传失败')
  }
}

function handleUploadError() {
  ElMessage.error('上传失败，请重试')
}

function removeAttachment() {
  form.attachment = ''
  form.attachment_name = ''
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
    const res = await getDocumentDetail(route.params.id)
    Object.assign(form, res.data)
  } finally {
    loading.value = false
  }
}

async function fetchCategories() {
  const res = await getCategoryList()
  categories.value = res.data
}

async function fetchParentDocs() {
  if (!form.category_id) {
    parentDocs.value = []
    return
  }
  const res = await getDocumentList({ category_id: form.category_id, page_size: 100 })
  parentDocs.value = res.data.list.filter(item => item.id !== Number(route.params.id))
}

watch(() => form.category_id, () => {
  form.parent_id = 0
  fetchParentDocs()
})

async function handleSubmit() {
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  
  submitting.value = true
  try {
    if (isEdit.value) {
      await updateDocument(route.params.id, form)
    } else {
      await createDocument(form)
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
// 附件上传样式
.upload-section {
  .file-uploader {
    display: inline-block;
  }
  
  .attachment-info {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 12px;
    padding: 12px 16px;
    background: var(--primary-50);
    border: 1px solid var(--primary-100);
    border-radius: 8px;
    
    .el-icon {
      color: var(--primary-600);
      font-size: 20px;
    }
    
    .file-name {
      flex: 1;
      color: var(--gray-700);
      font-size: 14px;
    }
  }
  
  .upload-tip {
    margin-top: 8px;
    font-size: 12px;
    color: var(--gray-400);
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
