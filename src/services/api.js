const TOKEN_KEY = 'nitipdong_token'
const USER_KEY = 'nitipdong_jwt_user'

let unauthorizedCallback = null

export function onUnauthorized(callback) {
  unauthorizedCallback = callback
}

export function getToken() {
  try {
    return localStorage.getItem(TOKEN_KEY)
  } catch {
    return null
  }
}

export function setToken(token) {
  try {
    if (token) {
      localStorage.setItem(TOKEN_KEY, token)
    } else {
      localStorage.removeItem(TOKEN_KEY)
    }
  } catch {}
}

export function getStoredUser() {
  try {
    const raw = localStorage.getItem(USER_KEY)
    return raw ? JSON.parse(raw) : null
  } catch {
    return null
  }
}

export function setStoredUser(user) {
  try {
    if (user) {
      localStorage.setItem(USER_KEY, JSON.stringify(user))
    } else {
      localStorage.removeItem(USER_KEY)
    }
  } catch {}
}

export function clearAuth() {
  try {
    localStorage.removeItem(TOKEN_KEY)
    localStorage.removeItem(USER_KEY)
  } catch {}
}

/**
 * Helper fetch dengan injeksi Authorization: Bearer <token> & handler 401 otomatis.
 */
export async function apiRequest(url, options = {}) {
  const { skipUnauthorizedHandler = false, headers = {}, ...rest } = options
  const token = getToken()

  const mergedHeaders = {
    Accept: 'application/json',
    ...headers,
  }

  const isFormData = typeof FormData !== 'undefined' && rest.body instanceof FormData

  if (rest.body && !isFormData && !mergedHeaders['Content-Type']) {
    mergedHeaders['Content-Type'] = 'application/json'
  }

  if (token) {
    mergedHeaders.Authorization = `Bearer ${token}`
  }

  const response = await fetch(url, {
    ...rest,
    headers: mergedHeaders,
  })

  let data = null
  try {
    data = await response.json()
  } catch {
    data = null
  }

  if (response.status === 401 && !skipUnauthorizedHandler) {
    clearAuth()
    if (typeof unauthorizedCallback === 'function') {
      unauthorizedCallback(data?.message || 'Sesi berakhir. Silakan login kembali.')
    }
  }

  return { response, data }
}

export async function loginApi(email, password) {
  const { response, data } = await apiRequest('/api/login', {
    method: 'POST',
    skipUnauthorizedHandler: true,
    body: JSON.stringify({ email, password }),
  })

  if (response.ok && data?.access_token) {
    setToken(data.access_token)
    setStoredUser(data.user)
  }

  return { response, data }
}

export async function registerApi(name, email, password) {
  const { response, data } = await apiRequest('/api/register', {
    method: 'POST',
    skipUnauthorizedHandler: true,
    body: JSON.stringify({ name, email, password }),
  })

  if (response.ok && data?.access_token) {
    setToken(data.access_token)
    setStoredUser(data.user)
  }

  return { response, data }
}

export async function meApi() {
  return apiRequest('/api/me', { method: 'GET' })
}

export async function logoutApi() {
  try {
    await apiRequest('/api/logout', {
      method: 'POST',
      skipUnauthorizedHandler: true,
    })
  } finally {
    clearAuth()
  }
}

export async function getKategorisApi() {
  return apiRequest('/api/kategoris', { method: 'GET' })
}

export async function getTitipansApi() {
  return apiRequest('/api/titipans', { method: 'GET' })
}

export async function createTitipanApi(payload) {
  const isFormData = typeof FormData !== 'undefined' && payload instanceof FormData
  return apiRequest('/api/titipans', {
    method: 'POST',
    body: isFormData ? payload : JSON.stringify(payload),
  })
}

export async function updateTitipanApi(id, payload) {
  const isFormData = typeof FormData !== 'undefined' && payload instanceof FormData
  if (isFormData) {
    if (!payload.has('_method')) {
      payload.append('_method', 'PUT')
    }
    return apiRequest(`/api/titipans/${id}`, {
      method: 'POST',
      body: payload,
    })
  }
  return apiRequest(`/api/titipans/${id}`, {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
}

export async function deleteTitipanApi(id) {
  return apiRequest(`/api/titipans/${id}`, {
    method: 'DELETE',
  })
}
