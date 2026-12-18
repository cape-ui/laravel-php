import { defineConfig, devices } from '@playwright/test';

const port = 5192;

export default defineConfig({
    testDir: './specs',
    workers: 1,
    forbidOnly: !!process.env.CI,
    reporter: process.env.CI ? 'github' : 'list',
    use: {
        baseURL: `http://localhost:${port}`,
        launchOptions: { executablePath: process.env.CHROME_PATH || undefined },
    },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'], viewport: { width: 1920, height: 1080 } } }],
    webServer: [
        {
            command: 'vendor/bin/testbench serve --port=8791',
            cwd: '../../..',
            url: 'http://127.0.0.1:8791/e2e/start',
            reuseExistingServer: !process.env.CI,
        },
        {
            command: `npx vite --port ${port} --strictPort`,
            url: `http://localhost:${port}`,
            reuseExistingServer: !process.env.CI,
        },
    ],
});
