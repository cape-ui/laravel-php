# Requests from the browser

Cape sends every request through the client the frontend hands it. For session-based
Laravel routes that client has to carry the CSRF token.

With Laravel Islands, `withCape` does it:

```js
import { startVueIslands } from '@aaix/laravel-islands/vue';
import { withCape } from '@aaix/laravel-islands/cape';

startVueIslands(islands, { setup: withCape() });
```

With Inertia or any other Vue app, pass a client to the plugin:

```js
import { createHttpClient, cape } from '@cape-ui/cape-ui/vue';

const token = () => decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '');

app.use(cape, { http: createHttpClient({ headers: () => ({ 'X-XSRF-TOKEN': token() }) }) });
```

Downloads, file content and thumbnails are plain links the browser opens itself; they rely
on the session cookie.
