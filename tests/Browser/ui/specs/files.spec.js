import { expect, test } from '@playwright/test';

const manager = (page) => page.locator('.cape-file-manager');
const row = (page, name) => manager(page).locator('[data-item-key]').filter({ hasText: name });
const onMac = (page) => page.evaluate(() => /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent));

test.describe('Cape file manager on the Laravel adapter', () => {
    let problems;

    test.beforeEach(async ({ page }) => {
        problems = [];
        page.on('pageerror', (error) => problems.push(error.message));
        await page.request.get('/e2e/start');
        await page.goto('/');
        await expect(row(page, 'readme.txt')).toBeVisible();
    });

    test('starts from the page props and opens a folder', async ({ page }) => {
        await expect(row(page, 'Contracts')).toBeVisible();
        await row(page, 'Contracts').dblclick();

        await expect(row(page, 'offer.txt')).toBeVisible();
        await expect(page).toHaveURL(/folder=1/);
        expect(problems).toEqual([]);
    });

    test('keeps a new folder and its name', async ({ page }) => {
        await row(page, 'readme.txt').click();
        await page.keyboard.press((await onMac(page)) ? 'Meta+Shift+N' : 'Control+Shift+N');

        const name = manager(page).locator('[data-item-key] input');
        await expect(name).toHaveValue('New folder');
        await name.fill('Invoices');
        await name.press('Enter');
        await expect(row(page, 'Invoices')).toBeVisible();

        await page.reload();
        await expect(row(page, 'Invoices')).toBeVisible();
    });

    test('stores an uploaded file and serves it back', async ({ page }) => {
        await manager(page).locator('input[type="file"]').first().setInputFiles({ name: 'notes.txt', mimeType: 'text/plain', buffer: Buffer.from('tide tables') });
        await expect(row(page, 'notes.txt')).toBeVisible();

        const contents = await (await page.request.get('/files/api/contents', { headers: { Accept: 'application/json' } })).json();
        const stored = contents.data.files.find((file) => file.name === 'notes.txt');

        expect(await (await page.request.get(stored.url)).text()).toBe('tide tables');
    });

    test('moves a file to the trash, undoes it, and puts it back from the trash', async ({ page }) => {
        const remove = (await onMac(page)) ? 'Meta+Backspace' : 'Delete';

        await row(page, 'readme.txt').click();
        await page.keyboard.press(remove);
        await expect(row(page, 'readme.txt')).toHaveCount(0);
        await manager(page).getByRole('button', { name: /Undo/ }).click();
        await expect(row(page, 'readme.txt')).toBeVisible();

        await row(page, 'readme.txt').click();
        await page.keyboard.press(remove);
        await expect(row(page, 'readme.txt')).toHaveCount(0);
        await manager(page).getByRole('button', { name: 'Trash' }).click();
        await manager(page).getByText('readme.txt', { exact: true }).click({ button: 'right' });
        await page.getByText('Put back', { exact: true }).click();

        await expect(row(page, 'readme.txt')).toBeVisible();
    });

    test('copies and moves between folders', async ({ page }) => {
        const mod = (await onMac(page)) ? 'Meta' : 'Control';

        await row(page, 'readme.txt').click();
        await page.keyboard.press(mod + '+C');
        await row(page, 'Photos').dblclick();
        await expect(page).toHaveURL(/folder=2/);
        await page.keyboard.press(mod + '+V');
        await expect(row(page, 'readme.txt')).toBeVisible();

        await manager(page).getByRole('button', { name: 'Back' }).click();
        await row(page, 'readme.txt').dragTo(row(page, 'Contracts'));
        await expect(row(page, 'readme.txt')).toHaveCount(0);

        await row(page, 'Contracts').dblclick();
        await expect(row(page, 'readme.txt')).toBeVisible();
    });

    test('finds a file by its content below the current folder', async ({ page }) => {
        await manager(page).getByPlaceholder('Search in Shared').fill('harbour');

        await expect(row(page, 'offer.txt')).toBeVisible();
        await expect(row(page, 'readme.txt')).toHaveCount(0);
    });

    test('keeps a comment and the chosen view', async ({ page }) => {
        await row(page, 'readme.txt').click();
        const comment = manager(page).getByPlaceholder(/comment/i);
        await comment.fill('Checked.');
        await comment.press('ControlOrMeta+Enter');
        await expect(manager(page).getByText('Checked.')).toBeVisible();

        await manager(page).getByRole('radio', { name: 'Thumbnails' }).click();
        await page.reload();

        await expect(manager(page).getByRole('radio', { name: 'Thumbnails' })).toBeChecked();
        await row(page, 'readme.txt').click();
        await expect(manager(page).getByText('Checked.')).toBeVisible();
    });

    test('remembers open tabs', async ({ page }) => {
        await page.keyboard.press('Alt+T');
        await expect(manager(page).getByRole('button', { name: 'New tab' })).toBeVisible();
        const saved = page.waitForResponse((response) => response.url().includes('/preferences') && response.request().postData()?.includes('"folder_id":1'));
        await row(page, 'Contracts').dblclick();
        await expect(row(page, 'offer.txt')).toBeVisible();
        await saved;

        await page.goto('/');

        await expect(manager(page).getByRole('button', { name: 'Close tab' })).toHaveCount(2);
    });
});
