import { createApp, h } from 'vue';
import { GlobalSearch, cape } from '@cape-ui/cape-ui/vue';
import { http, pageProps } from './client.js';
import './style.css';

const props = await pageProps('/search/props');

window.visited = [];

createApp({ render: () => h('main', { class: 'mx-auto max-w-md p-6' }, [h(GlobalSearch, props)]) })
    .use(cape, { http, navigate: (url) => window.visited.push(url) })
    .mount('#app');
