import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

// Cape comes from npm in an application; here it is read from the checkout beside this package.
const capeRoot = fileURLToPath(new URL('../../../../cape-ui/', import.meta.url));
const manifest = JSON.parse(readFileSync(`${capeRoot}package.json`, 'utf8'));

const alias = Object.entries(manifest.exports)
    .map(([subpath, target]) => ({ name: subpath === '.' ? manifest.name : `${manifest.name}${subpath.slice(1)}`, target: `${capeRoot}${target.slice(2)}` }))
    .sort((a, b) => b.name.length - a.name.length)
    .map(({ name, target }) => ({ find: new RegExp(`^${name}$`), replacement: target }));

export default defineConfig({
    plugins: [vue(), tailwindcss()],
    resolve: { dedupe: ['vue'], alias },
    server: {
        fs: { allow: ['../../../..'] },
        proxy: { '^/(files|search|invoices|e2e)(/|\\?|$)': { target: 'http://127.0.0.1:8791', changeOrigin: false } },
    },
});
