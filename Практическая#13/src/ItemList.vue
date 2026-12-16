<script setup>
defineProps({ items: { type: Array, required: true } })
const emit = defineEmits(['toggle'])
</script>
<template>
  <ul>
    <li v-for="item in items" :key="item.id">
      {{ item.title }} —
      <button type="button" @click="emit('toggle', item.id)">
        {{ item.active ? 'Активен' : 'Неактивен' }}
      </button>
    </li>
  </ul>
</template>
