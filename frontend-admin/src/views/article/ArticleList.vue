<template>
  <div class="article-list">
    <div class="page-card">
      <div class="page-header">
        <h2 class="page-title">文章管理</h2>
        <el-button type="primary" @click="$router.push('/article/create')">
          <el-icon><Plus /></el-icon>
          发布文章
        </el-button>
      </div>
      
      <div class="search-form">
        <el-input
          v-model="searchParams.title"
          placeholder="搜索文章标题"
          clearable
          style="width: 200px"
          @keyup.enter="handleSearch"
        />
        <el-select v-model="searchParams.category_id" placeholder="选择分类" clearable style="width: 150px">
          <el-option
            v-for="item in categories"
            :key="item.id"
            :label="item.name"
            :value="item.id"
          />
        </el-select>
        <el-select v-model="searchParams.status" placeholder="状态" clearable style="width: 120px">
          <el-option label="已发布" :value="1" />
          <el-option label="草稿" :value="0" />
        </el-select>
        <el-button type="primary" @click="handleSearch">搜索</el-button>
        <el-button @click="handleReset">重置</el-button>
      </div>
      
      <el-table :data="list" v-loading="loading" stripe>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="title" label="标题" min-width="200" show-overflow-tooltip />
        <el-table-column label="分类" width="120">
          <template #default="{ row }">
            {{ row.category?.name || '-' }}
          </template>
        </el-table-column>
        <el-table-column prop="view_count" label="浏览量" width="100" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'">
              {{ row.status === 1 ? '已发布' : '草稿' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="created_at" label="创建时间" width="180" />
        <el-table-column label="操作" width="150" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" link @click="handleEdit(row)">编辑</el-button>
            <el-popconfirm title="确定删除该文章吗？" @confirm="handleDelete(row)">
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
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { getArticleList, deleteArticle, getCategoryList } from '@/api/article'

const router = useRouter()
const loading = ref(false)
const list = ref([])
const categories = ref([])

const searchParams = reactive({
  title: '',
  category_id: '',
  status: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 10,
  total: 0
})

async function fetchList() {
  loading.value = true
  try {
    const res = await getArticleList({
      ...searchParams,
      page: pagination.page,
      page_size: pagination.pageSize
    })
    list.value = res.data.list
    pagination.total = res.data.total
  } finally {
    loading.value = false
  }
}

async function fetchCategories() {
  const res = await getCategoryList()
  categories.value = res.data
}

function handleSearch() {
  pagination.page = 1
  fetchList()
}

function handleReset() {
  searchParams.title = ''
  searchParams.category_id = ''
  searchParams.status = ''
  handleSearch()
}

function handleEdit(row) {
  router.push(`/article/edit/${row.id}`)
}

async function handleDelete(row) {
  await deleteArticle(row.id)
  ElMessage.success('删除成功')
  fetchList()
}

onMounted(() => {
  fetchList()
  fetchCategories()
})
</script>
