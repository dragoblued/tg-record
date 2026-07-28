import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api',
})

// Attach Telegram WebAuth headers to every request
api.interceptors.request.use((config) => {
  if (window.Telegram?.WebApp) {
    const initData = window.Telegram.WebApp.initData
    if (initData) {
      config.headers['X-Telegram-Init-Data'] = initData
    }
  }
  return config
})

export async function fetchServices(staffId = null) {
  const params = staffId ? { staff_id: staffId } : {}
  const { data } = await api.get('/services', { params })
  return data
}

export async function fetchStaff(serviceId = null) {
  const params = serviceId ? { service_id: serviceId } : {}
  const { data } = await api.get('/staff', { params })
  return data
}

export async function fetchSlots(serviceId, date, staffId = null) {
  const params = { service_id: serviceId, date }
  if (staffId) {
    params.staff_id = staffId
  }
  const { data } = await api.get('/slots', { params })
  return data
}

export async function bookSlot(payload) {
  const { data } = await api.post('/bookings', payload)
  return data
}
