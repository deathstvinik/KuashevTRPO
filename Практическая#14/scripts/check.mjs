import { readdirSync, readFileSync } from 'node:fs'
import { execFileSync } from 'node:child_process'
import { parse, compileScript, compileTemplate } from '@vue/compiler-sfc'

for (const file of readdirSync('src').map(name => 'src/' + name)) {
  if (file.endsWith('.js')) execFileSync(process.execPath, ['--check', file], { stdio: 'inherit' })
  if (!file.endsWith('.vue')) continue
  const { descriptor, errors } = parse(readFileSync(file, 'utf8'), { filename: file })
  if (errors.length) throw new Error(file + ': ' + errors.join(', '))
  compileScript(descriptor, { id: file })
  const template = compileTemplate({ source: descriptor.template.content, filename: file, id: file })
  if (template.errors.length) throw new Error(file + ': ' + template.errors.join(', '))
}
console.log('Синтаксис JS и Vue проверен.')
