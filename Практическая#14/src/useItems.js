import { computed, ref, watch } from 'vue'
import brokenUrl from '../dataset/broken_items.json?url'
import itemsUrl from '../dataset/items.json?url'
import { filterItems, loadItems, toggleItem } from './items.js'

export function useItems() {
  const items = ref([])
  const source = ref('regular')
  const filter = ref('all')
  const loading = ref(true)
  const error = ref('')
  const visibleItems = computed(() => filterItems(items.value, filter.value))
  function toggle(id) {
    items.value = toggleItem(items.value, id)
  }

  watch(source, async (value, _, onCleanup) => {
    let current = true
    onCleanup(() => { current = false })
    loading.value = true
    error.value = ''
    try {
      const result = await loadItems(value === 'broken' ? brokenUrl : itemsUrl)
      if (current) items.value = result
    } catch {
      if (current) error.value = 'Не удалось загрузить список.'
    } finally {
      if (current) loading.value = false
    }
  }, { immediate: true })
  return { source, filter, loading, error, visibleItems, toggle }
}
