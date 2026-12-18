import { createApp, h } from 'vue';
import { cape } from '@cape-ui/cape-ui/vue';
import { http, pageProps } from './client.js';
import Invoices from './Invoices.vue';
import './style.css';

const props = await pageProps('/invoices/page');

createApp({ render: () => h(Invoices, props) })
    .use(cape, { http })
    .mount('#app');
