import { computed, onMounted, ref } from 'vue'
import itemsUrl from '../dataset/items.json?url'
import { filterItems, loadItems, toggleItem } from './items.js'

export function useItems() {
  const items = ref([])
  const filter = ref('all')
  const loading = ref(true)
  const error = ref('')
  const visibleItems = computed(() => filterItems(items.value, filter.value))
  function toggle(id) {
    items.value = toggleItem(items.value, id)
  }

  onMounted(async () => {
    loading.value = true
    error.value = ''
    try {
      items.value = await loadItems(itemsUrl)
    } catch {
      error.value = 'Не удалось загрузить список.'
    } finally {
      loading.value = false
    }
  })
  return { filter, loading, error, visibleItems, toggle }
}
