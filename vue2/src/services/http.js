import axios from 'axios'

const http = axios.create({
  baseURL: process.env.VUE_APP_API_URL || '/api/v1',
  timeout: 15000
})

http.interceptors.request.use(
  (config) => {
    // Headers or auth tokens can be appended here when necessary
    return config
  },
  (error) => Promise.reject(error)
)

http.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response) {
      console.error('API error:', error.response.status, error.response.data)
    } else {
      console.error('API error:', error.message)
    }
    return Promise.reject(error)
  }
)

export default http
