<template>
  <div class="seo-list">
    <div class="page-card">
      <div class="page-header">
        <h2 class="page-title">SEO设置</h2>
        <el-button type="primary" @click="handleAdd">
          <el-icon><Plus /></el-icon>
          添加页面
        </el-button>
      </div>
      
      <el-table :data="list" v-loading="loading" stripe>
        <el-table-column prop="page_key" label="页面标识" width="150" />
        <el-table-column prop="title" label="页面标题" min-width="200" show-overflow-tooltip />
        <el-table-column prop="keywords" label="关键词" min-width="200" show-overflow-tooltip />
        <el-table-column prop="description" label="描述" min-width="200" show-overflow-tooltip />
        <el-table-column prop="updated_at" label="更新时间" width="180" />
        <el-table-column label="操作" width="150" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" link @click="handleEdit(row)">编辑</el-button>
            <el-popconfirm title="确定删除该SEO配置吗？" @confirm="handleDelete(row)">
              <template #reference>
                <el-button type="danger" link>删除</el-button>
              </template>
            </el-popconfirm>
          </template>
        </el-table-column>
      </el-table>
    </div>
    
    <el-dialog v-model="dialogVisible" :title="isAdd ? '添加SEO配置' : '编辑SEO配置'" width="600px">
      <el-form ref="formRef" :model="form" :rules="rules" label-width="100px">
        <el-form-item label="页面标识" prop="page_key">
          <el-input v-model="form.page_key" placeholder="如: home, article, document" :disabled="!isAdd" />
        </el-form-item>
        <el-form-item label="页面标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入页面标题" maxlength="200" show-word-limit />
        </el-form-item>
        <el-form-item label="关键词" prop="keywords">
          <el-input v-model="form.keywords" placeholder="多个关键词用逗号分隔" maxlength="200" show-word-limit />
        </el-form-item>
        <el-form-item label="描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="页面描述" maxlength="500" show-word-limit />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" :loading="submitting" @click="handleSubmit">保存</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getSeoList, saveSeo, deleteSeo } from '@/api/seo'

const loading = ref(false)
const list = ref([])
const dialogVisible = ref(false)
const isAdd = ref(true)
const submitting = ref(false)
const formRef = ref(null)

const form = reactive({
  page_key: '',
  title: '',
  keywords: '',
  description: ''
})

const rules = {
  page_key: [{ required: true, message: '请输入页面标识', trigger: 'blur' }],
  title: [{ required: true, message: '请输入页面标题', trigger: 'blur' }]
}

async function fetchList() {
  loading.value = true
  try {
    const res = await getSeoList()
    list.value = res.data
  } finally {
    loading.value = false
  }
}

function handleAdd() {
  isAdd.value = true
  form.page_key = ''
  form.title = ''
  form.keywords = ''
  form.description = ''
  dialogVisible.value = true
}

function handleEdit(row) {
  isAdd.value = false
  form.page_key = row.page_key
  form.title = row.title
  form.keywords = row.keywords
  form.description = row.description
  dialogVisible.value = true
}

async function handleSubmit() {
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  
  submitting.value = true
  try {
    await saveSeo(form)
    ElMessage.success('保存成功')
    dialogVisible.value = false
    fetchList()
  } finally {
    submitting.value = false
  }
}

async function handleDelete(row) {
  try {
    await deleteSeo(row.page_key)
    ElMessage.success('删除成功')
    fetchList()
  } catch (e) {
    // 错误已在拦截器处理
  }
}

onMounted(() => {
  fetchList()
})
</script>
