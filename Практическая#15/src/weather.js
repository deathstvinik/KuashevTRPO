import fields from '../dataset/api_fields.json' with { type: 'json' }
import mock from '../dataset/mock_forecast.json' with { type: 'json' }
import codes from '../dataset/weather_codes.json' with { type: 'json' }

export function describeWeather(code) {
  const icons = {
    0: { path: 'M12 2v3M12 19v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M19 5l-2 2M7 17l-2 2', circle: true },
    61: { path: 'M5 15a4 4 0 1 1 1-8 6 6 0 0 1 11 2 3 3 0 0 1 1 6H5m3 2-1 3m6-3-1 3m6-3-1 3' }
  }
  const cloud = { path: 'M5 17a4 4 0 1 1 1-8 6 6 0 0 1 11 2 3 3 0 0 1 1 6H5' }
  return { label: codes[code] ?? 'Неизвестная погода', ...(icons[code] ?? cloud) }
}

export function forecastUrl(city) {
  const url = new URL('https://api.open-meteo.com/v1/forecast')
  url.search = new URLSearchParams({
    latitude: city.latitude,
    longitude: city.longitude,
    timezone: city.timezone,
    current: fields.current.join(','),
    daily: fields.daily.join(','),
    forecast_days: '3',
    wind_speed_unit: 'ms'
  })
  return url
}

export function parseForecast(raw) {
  const current = raw?.current
  const daily = raw?.daily
  const dates = daily?.time
  if (!fields.current.every(key => Number.isFinite(current?.[key])) ||
      !Array.isArray(dates) || !dates.length ||
      new Set(dates).size !== dates.length ||
      !dates.every(date => typeof date === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(date)) ||
      !fields.daily.every(key => Array.isArray(daily[key]) &&
        daily[key].length === dates.length && dates.every((_, i) => Number.isFinite(daily[key][i])))) {
    throw new Error('Сервис вернул некорректный прогноз.')
  }

  return {
    current: {
      temperature: current.temperature_2m,
      wind: current.wind_speed_10m,
      weather: describeWeather(current.weather_code)
    },
    daily: dates.map((date, i) => ({
      date,
      min: daily.temperature_2m_min[i],
      max: daily.temperature_2m_max[i],
      weather: describeWeather(daily.weather_code[i])
    }))
  }
}

export async function fetchForecast(city, offline, signal) {
  if (offline) return parseForecast(mock)

  let response
  try {
    response = await fetch(forecastUrl(city), { signal })
  } catch (error) {
    if (error.name === 'AbortError') throw error
    throw new Error('Нет связи с сервисом погоды. Включите демо или повторите запрос.')
  }
  if (!response.ok) throw new Error('Сервис погоды недоступен. Повторите запрос.')

  let raw
  try {
    raw = await response.json()
  } catch {
    throw new Error('Сервис вернул некорректный прогноз.')
  }
  return parseForecast(raw)
}
