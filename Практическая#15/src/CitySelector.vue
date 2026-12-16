<script setup>
const props = defineProps({ cities: { type: Array, required: true } })
const emit = defineEmits(['select'])

function select(event) {
  emit('select', props.cities.find(city => city.name === event.target.value) ?? null)
}
</script>

<template>
  <label>Город
    <select @change="select">
      <option value="">Выберите город</option>
      <option v-for="city in cities" :key="city.name" :value="city.name">{{ city.name }}</option>
    </select>
  </label>
</template>
