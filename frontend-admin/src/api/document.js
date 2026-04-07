import request from './request'

// 文档
export function getDocumentList(params) {
  return request.get('/admin/document', { params })
}

export function getDocumentDetail(id) {
  return request.get(`/admin/document/${id}`)
}

export function createDocument(data) {
  return request.post('/admin/document', data)
}

export function updateDocument(id, data) {
  return request.put(`/admin/document/${id}`, data)
}

export function deleteDocument(id) {
  return request.delete(`/admin/document/${id}`)
}

// 分类
export function getCategoryList() {
  return request.get('/admin/document-category')
}

export function createCategory(data) {
  return request.post('/admin/document-category', data)
}

export function updateCategory(id, data) {
  return request.put(`/admin/document-category/${id}`, data)
}

export function deleteCategory(id) {
  return request.delete(`/admin/document-category/${id}`)
}
