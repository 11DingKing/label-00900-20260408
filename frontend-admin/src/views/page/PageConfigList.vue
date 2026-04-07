<template>
  <div class="page-config-list">
    <div class="page-card">
      <div class="page-header">
        <h2 class="page-title">页面配置</h2>
        <el-button type="primary" @click="handleAdd">
          <el-icon><Plus /></el-icon>
          添加页面
        </el-button>
      </div>
      
      <el-table :data="list" v-loading="loading" stripe>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="page_key" label="页面标识" width="150" />
        <el-table-column prop="page_name" label="页面名称" min-width="200" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'">
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="updated_at" label="更新时间" width="180" />
        <el-table-column label="操作" width="200" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" link @click="handleDesign(row)">设计</el-button>
            <el-button type="warning" link @click="handleEdit(row)">编辑</el-button>
            <el-popconfirm title="确定删除该配置吗？" @confirm="handleDelete(row)">
              <template #reference>
                <el-button type="danger" link>删除</el-button>
              </template>
            </el-popconfirm>
          </template>
        </el-table-column>
      </el-table>
      
      <div class="pagination-wrapper">
        <el-pagination
          v-model:current-page="pagination.page"
          v-model:page-size="pagination.pageSize"
          :total="pagination.total"
          :page-sizes="[10, 20, 50]"
          layout="total, sizes, prev, pager, next"
          @size-change="fetchList"
          @current-change="fetchList"
        />
      </div>
    </div>
    
    <el-dialog v-model="dialogVisible" :title="editId ? '编辑页面' : '添加页面'" width="500px">
      <el-form ref="formRef" :model="form" :rules="rules" label-width="100px">
        <el-form-item label="页面标识" prop="page_key">
          <el-input v-model="form.page_key" placeholder="如: home, about" :disabled="!!editId" />
        </el-form-item>
        <el-form-item label="页面名称" prop="page_name">
          <el-input v-model="form.page_name" placeholder="请输入页面名称" />
        </el-form-item>
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio :label="1">启用</el-radio>
            <el-radio :label="0">禁用</el-radio>
          </el-radio-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" :loading="submitting" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { getPageConfigList, createPageConfig, updatePageConfig, deletePageConfig } from '@/api/pageConfig'

const router = useRouter()
const loading = ref(false)
const list = ref([])
const dialogVisible = ref(false)
const editId = ref(null)
const submitting = ref(false)
const formRef = ref(null)

const pagination = reactive({
  page: 1,
  pageSize: 10,
  total: 0
})

const form = reactive({
  page_key: '',
  page_name: '',
  config: { components: [] },
  status: 1
})

const rules = {
  page_key: [
    { required: true, message: '请输入页面标识', trigger: 'blur' },
    { pattern: /^[a-zA-Z0-9_]+$/, message: '只能包含字母、数字和下划线', trigger: 'blur' }
  ],
  page_name: [{ required: true, message: '请输入页面名称', trigger: 'blur' }]
}

async function fetchList() {
  loading.value = true
  try {
    const res = await getPageConfigList({
      page: pagination.page,
      page_size: pagination.pageSize
    })
    list.value = res.data.list
    pagination.total = res.data.total
  } finally {
    loading.value = false
  }
}

function handleAdd() {
  editId.value = null
  form.page_key = ''
  form.page_name = ''
  form.config = { components: [] }
  form.status = 1
  dialogVisible.value = true
}

function handleEdit(row) {
  editId.value = row.id
  form.page_key = row.page_key
  form.page_name = row.page_name
  form.config = row.config || { components: [] }
  form.status = row.status
  dialogVisible.value = true
}

function handleDesign(row) {
  router.push(`/page-config/design/${row.id}`)
}

async function handleSubmit() {
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  
  submitting.value = true
  try {
    if (editId.value) {
      await updatePageConfig(editId.value, form)
    } else {
      await createPageConfig(form)
    }
    ElMessage.success('保存成功')
    dialogVisible.value = false
    fetchList()
  } catch (e) {
    // 错误已在拦截器中处理
  } finally {
    submitting.value = false
  }
}

async function handleDelete(row) {
  try {
    await deletePageConfig(row.id)
    ElMessage.success('删除成功')
    fetchList()
  } catch (e) {
    // 错误已在拦截器中处理
  }
}

onMounted(() => {
  fetchList()
})
</script>
