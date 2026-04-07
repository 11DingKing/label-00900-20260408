import axios from 'axios'

const request = axios.create({
  baseURL: '/api',
  timeout: 30000
})

request.interceptors.response.use(
  response => {
    const res = response.data
    if (res.code !== 0) {
      console.error(res.msg)
      return Promise.reject(new Error(res.msg))
    }
    return res
  },
  error => {
    console.error('请求失败:', error.message)
    return Promise.reject(error)
  }
)

export default request
