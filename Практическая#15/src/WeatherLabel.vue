<script setup>
defineProps({ weather: { type: Object, required: true } })
</script>

<template>
  <span class="weather">
    <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
      <circle v-if="weather.circle" cx="12" cy="12" r="4" />
      <path :d="weather.path" />
    </svg>
    {{ weather.label }}
  </span>
</template>
