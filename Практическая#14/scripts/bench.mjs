import { performance } from 'node:perf_hooks'
import { readFileSync } from 'node:fs'
import { computed, ref } from 'vue'
import { filterItems } from '../src/items.js'

const read = file => JSON.parse(readFileSync(new URL('../dataset/' + file, import.meta.url), 'utf8'))
const original = read('items.json')
const scenarios = read('performance_cases.json')

function measure(items, switches, repeats, useComputed) {
  const filter = ref('all')
  const visible = computed(() => filterItems(items, filter.value))
  let total = 0
  const start = performance.now()
  for (let i = 0; i < repeats; i++) {
    for (let j = 0; j < switches; j++) {
      filter.value = j % 2 ? 'all' : 'active'
      const get = () => useComputed ? visible.value : filterItems(items, filter.value)
      total += get().length
      total += get().length
      total += get().length
    }
  }
  return { ms: (performance.now() - start).toFixed(2), total }
}

for (const scenario of scenarios) {
  const items = scenario.items
    ? Array.from({ length: scenario.items }, (_, i) => ({ id: i + 1, active: i % 2 === 0 }))
    : original
  const switches = scenario.switches ?? 2
  const repeats = 1000
  measure(items, switches, 30, false)
  measure(items, switches, 30, true)
  const before = measure(items, switches, repeats, false)
  const after = measure(items, switches, repeats, true)
  if (before.total !== after.total) throw new Error('Результаты фильтрации различаются')
  console.log('| ' + scenario.case + ' | ' + before.ms + ' | ' + after.ms + ' |')
}
