import { defineStore } from 'pinia'
import { ref } from 'vue'
import { login as loginApi, getAdminInfo } from '@/api/auth'

export const useUserStore = defineStore('user', () => {
  const token = ref(localStorage.getItem('token') || '')
  const userInfo = ref(null)

  async function login(username, password) {
    const res = await loginApi({ username, password })
    token.value = res.data.token
    localStorage.setItem('token', res.data.token)
    userInfo.value = {
      id: res.data.admin_id,
      username: res.data.username,
      nickname: res.data.nickname
    }
    return res
  }

  async function fetchUserInfo() {
    const res = await getAdminInfo()
    userInfo.value = res.data
    return res
  }

  function logout() {
    token.value = ''
    userInfo.value = null
    localStorage.removeItem('token')
  }

  return {
    token,
    userInfo,
    login,
    fetchUserInfo,
    logout
  }
})
