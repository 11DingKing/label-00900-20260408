import request from './request'

export function getIpBlacklist(params) {
  return request.get('/admin/ip-blacklist', { params })
}

export function addIpBlacklist(data) {
  return request.post('/admin/ip-blacklist', data)
}

export function removeIpBlacklist(id) {
  return request.delete(`/admin/ip-blacklist/${id}`)
}
