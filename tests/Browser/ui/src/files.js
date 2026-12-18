import { createApp, h } from 'vue';
import { FileManager, cape } from '@cape-ui/cape-ui/vue';
import { http, pageProps } from './client.js';
import './style.css';

const props = await pageProps(`/files/props${location.search}`);

createApp({ render: () => h(FileManager, props) })
    .use(cape, { http })
    .mount('#app');
