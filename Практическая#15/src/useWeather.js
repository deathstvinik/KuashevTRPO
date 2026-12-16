import { ref } from 'vue'
import { fetchForecast } from './weather.js'

export function useWeather() {
  const data = ref(null)
  const error = ref('')
  const loading = ref(false)
  const updatedAt = ref(null)
  let request = 0

  async function load(city, offline) {
    const id = ++request
    data.value = null
    error.value = ''
    loading.value = Boolean(city)
    if (!city) return

    try {
      const result = await fetchForecast(city, offline)
      if (id !== request) return
      data.value = result
      updatedAt.value = new Date()
    } catch (problem) {
      if (id === request) error.value = problem.message
    } finally {
      if (id === request) loading.value = false
    }
  }

  return { data, error, loading, updatedAt, load }
}
