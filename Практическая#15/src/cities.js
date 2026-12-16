import csv from '../dataset/cities.csv?raw'

export const cities = csv.trim().split(/\r?\n/).slice(1).map(row => {
  const [name, latitude, longitude, timezone] = row.split(';')
  return { name, latitude, longitude, timezone }
})
