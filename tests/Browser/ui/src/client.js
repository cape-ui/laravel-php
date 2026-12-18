import { createHttpClient } from '@cape-ui/cape-ui/vue';

const token = () => decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '');

export const http = createHttpClient({ headers: () => ({ 'X-XSRF-TOKEN': token() }) });

export async function pageProps(url) {
    const response = await fetch(url, { headers: { Accept: 'application/json' } });

    return response.json();
}
