import assert from 'node:assert/strict'
import { test } from 'node:test'
import { readFileSync } from 'node:fs'
import { filterItems, itemTitle, toggleItem } from '../src/items.js'

const items = JSON.parse(readFileSync(new URL('../dataset/broken_items.json', import.meta.url)))
const cases = JSON.parse(readFileSync(new URL('../dataset/bug_cases.json', import.meta.url)))
const list = readFileSync(new URL('../src/ItemList.vue', import.meta.url), 'utf8')

const checks = {
  B01: () => assert.deepEqual(filterItems(items, 'active').map(item => item.id), [1, 3]),
  B02: () => {
    const changed = toggleItem(items, 1)
    assert.equal(items[0].active, true)
    assert.equal(changed[0].active, false)
    assert.match(list, /emit\('toggle', item.id\)/)
  },
  B03: () => assert.match(list, /:key="item.id"/),
  B04: () => assert.deepEqual(items.map(itemTitle), ['OK', 'Без названия', 'Без названия'])
}
for (const { id, description } of cases) test(id + ' ' + description, checks[id])
