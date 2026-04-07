import request from './request'

export function getSeoList() {
  return request.get('/admin/seo')
}

export function saveSeo(data) {
  return request.post('/admin/seo', data)
}

export function deleteSeo(pageKey) {
  return request.delete(`/admin/seo/${pageKey}`)
}
