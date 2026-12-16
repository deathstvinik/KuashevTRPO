import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { test } from 'node:test'
import { filterItems, toggleItem } from '../src/items.js'

const read = name => JSON.parse(readFileSync(new URL('../dataset/' + name, import.meta.url), 'utf8'))
for (const { case: name, items } of read('edge_cases.json')) {
  test(name, () => {
    assert.deepEqual(filterItems(items, 'all'), items)
    assert.deepEqual(filterItems(items, 'active'), [])
  })
}
test('Пять активных элементов и изменение статуса', () => {
  const items = read('items.json')
  assert.equal(filterItems(items, 'active').length, 5)
  assert.equal(filterItems(toggleItem(items, 1), 'active').length, 6)
})
