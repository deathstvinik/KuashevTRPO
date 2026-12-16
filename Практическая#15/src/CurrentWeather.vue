<script setup>
import WeatherLabel from './WeatherLabel.vue'
defineProps({ weather: { type: Object, required: true } })
</script>

<template>
  <section>
    <h2>Сейчас</h2>
    <p><WeatherLabel :weather="weather.weather" /></p>
    <p>{{ weather.temperature }} °C · Ветер {{ weather.wind }} м/с</p>
  </section>
</template>
