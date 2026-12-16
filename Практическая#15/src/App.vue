<script setup>
import { ref, watch } from 'vue'
import CitySelector from './CitySelector.vue'
import CurrentWeather from './CurrentWeather.vue'
import ForecastList from './ForecastList.vue'
import { cities } from './cities.js'
import { useWeather } from './useWeather.js'

const city = ref(null)
const offline = ref(false)
const { data, error, loading, updatedAt, load } = useWeather()
watch([city, offline], () => load(city.value, offline.value))
</script>

<template>
  <main>
    <h1>Погода по городам</h1>
    <CitySelector :cities="cities" @select="city = $event" />
    <p><label><input v-model="offline" type="checkbox"> Демо без интернета</label></p>
    <button type="button" :disabled="!city || loading" @click="load(city, offline)">Обновить</button>
    <p v-if="!city">Выберите город.</p>
    <p v-if="loading" role="status">Загрузка…</p>
    <p v-if="error" role="alert">{{ error }}</p>
    <template v-if="data">
      <p>Обновлено: {{ updatedAt.toLocaleTimeString('ru-RU') }}</p>
      <CurrentWeather :weather="data.current" />
      <ForecastList :days="data.daily" />
    </template>
  </main>
</template>
