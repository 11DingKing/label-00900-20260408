import request from './request'

export function getPageConfigList(params) {
  return request.get('/admin/page-config', { params })
}

export function getPageConfigDetail(id) {
  return request.get(`/admin/page-config/${id}`)
}

export function createPageConfig(data) {
  return request.post('/admin/page-config', data)
}

export function updatePageConfig(id, data) {
  return request.put(`/admin/page-config/${id}`, data)
}

export function deletePageConfig(id) {
  return request.delete(`/admin/page-config/${id}`)
}
