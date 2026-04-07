import request from './request'

// 文章
export function getArticleList(params) {
  return request.get('/admin/article', { params })
}

export function getArticleDetail(id) {
  return request.get(`/admin/article/${id}`)
}

export function createArticle(data) {
  return request.post('/admin/article', data)
}

export function updateArticle(id, data) {
  return request.put(`/admin/article/${id}`, data)
}

export function deleteArticle(id) {
  return request.delete(`/admin/article/${id}`)
}

// 分类
export function getCategoryList() {
  return request.get('/admin/article-category')
}

export function createCategory(data) {
  return request.post('/admin/article-category', data)
}

export function updateCategory(id, data) {
  return request.put(`/admin/article-category/${id}`, data)
}

export function deleteCategory(id) {
  return request.delete(`/admin/article-category/${id}`)
}
