export function filterItems(items, filter) {
  return filter === 'active' ? items.filter(item => item.active === true) : items
}

export function toggleItem(items, id) {
  return items.map(item => item.id === id ? { ...item, active: !item.active } : item)
}

export async function loadItems(url) {
  const response = await fetch(url)
  if (!response.ok) throw new Error('Не удалось загрузить список.')
  const items = await response.json()
  if (!Array.isArray(items)) throw new Error('Некорректный список.')
  return items
}

export function itemTitle(item) {
  return item.title?.trim() || 'Без названия'
}
