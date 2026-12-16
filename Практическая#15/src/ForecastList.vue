<script setup>
import WeatherLabel from './WeatherLabel.vue'
defineProps({ days: { type: Array, required: true } })
</script>

<template>
  <section>
    <h2>Прогноз на три дня</h2>
    <ul class="forecast">
      <li v-for="day in days" :key="day.date">
        <time :datetime="day.date">{{ day.date }}</time>
        <WeatherLabel :weather="day.weather" />
        <span>{{ day.min }}…{{ day.max }} °C</span>
      </li>
    </ul>
  </section>
</template>
