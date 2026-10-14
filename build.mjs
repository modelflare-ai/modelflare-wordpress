// Copies the logo into the plugin and packs modelflare/ as the WordPress.org
// upload zip. Requires python3 for its zipfile module.
import { execFileSync } from 'node:child_process'
import { copyFile, mkdir, rm } from 'node:fs/promises'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const root = path.dirname(fileURLToPath(import.meta.url))
const plugin = path.join(root, 'modelflare')
await mkdir(path.join(plugin, 'assets'), { recursive: true })
await copyFile(path.join(root, './shared/brand/icon-512.png'), path.join(plugin, 'assets/logo.png'))
await copyFile(path.join(root, 'LICENSE'), path.join(plugin, 'LICENSE'))

const archive = path.join(root, 'dist/modelflare.zip')
await mkdir(path.dirname(archive), { recursive: true })
await rm(archive, { force: true })
execFileSync('python3', ['-m', 'zipfile', '-c', archive, 'modelflare'], { cwd: root, stdio: 'inherit' })
console.log(`Wrote ${path.relative(root, archive)}`)
