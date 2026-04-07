import request from './request'

// 文章
export function getArticleList(params) {
  return request.get('/article', { params })
}

export function getArticleDetail(id) {
  return request.get(`/article/${id}`)
}

export function getArticleCategories() {
  return request.get('/article-category')
}

// 文档
export function getDocumentTree(categoryId) {
  return request.get('/document', { params: { category_id: categoryId } })
}

export function getDocumentDetail(id) {
  return request.get(`/document/${id}`)
}

export function getDocumentCategories() {
  return request.get('/document-category')
}

// SEO
export function getSeo(pageKey) {
  return request.get(`/seo/${pageKey}`)
}

// 页面配置
export function getPageConfig(pageKey) {
  return request.get(`/page-config/${pageKey}`)
}
