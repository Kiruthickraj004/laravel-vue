export function apiFetch(url, options = {}) {
  const token = localStorage.getItem('token')

  return fetch(url, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers
    }
  }).then(response => {
    if (response.status === 401) {
      // Token invalid or expired
      localStorage.removeItem('token')
      window.location.reload()
    }
    return response
  })
}
