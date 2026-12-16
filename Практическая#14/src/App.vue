<script setup>
import ItemList from './ItemList.vue'
import { useItems } from './useItems.js'

const { filter, loading, error, visibleItems, toggle, source } = useItems()
</script>
<template>
  <main>
    <h1>Список элементов</h1>
    <label>Фильтр
      <select v-model="filter">
        <option value="all">Все</option>
        <option value="active">Активные</option>
      </select>
    </label>
    <p><label>Данные
      <select v-model="source">
        <option value="regular">Обычные</option>
        <option value="broken">С пропусками</option>
      </select>
    </label></p>
    <p v-if="loading" role="status">Загрузка…</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="!visibleItems.length">Нет элементов.</p>
    <ItemList v-else :items="visibleItems" @toggle="toggle" />
  </main>
</template>
