import { expect, test } from '@playwright/test';

const dialog = (page) => page.getByRole('dialog');
const field = (page) => dialog(page).getByRole('textbox', { name: 'Search' });
const options = (page) => dialog(page).getByRole('option');

test.describe('Cape search on the Laravel adapter', () => {
    test.beforeEach(async ({ page }) => {
        await page.request.get('/e2e/start');
        await page.goto('/search.html');
    });

    test('finds files through a search source and draws the icon the answer carries', async ({ page }) => {
        await page.getByRole('button', { name: 'Search' }).click();
        await field(page).fill('offer');

        await expect(options(page)).toHaveCount(1);
        await expect(dialog(page).getByRole('heading', { name: 'Files' })).toBeVisible();
        await expect(options(page).first()).toContainText('Shared › Contracts');
        await expect(options(page).first().locator('svg path')).not.toHaveCount(0);
    });

    test('opens a hit and offers it again as recent', async ({ page }) => {
        await page.getByRole('button', { name: 'Search' }).click();
        await field(page).fill('offer');
        await expect(options(page)).toHaveCount(1);
        await page.keyboard.press('ArrowDown');
        await page.keyboard.press('Enter');

        await expect(dialog(page)).toBeHidden();
        expect((await page.evaluate(() => window.visited))[0]).toContain('volume=shared&folder=1&file=2&preview=1');

        await page.reload();
        await page.getByRole('button', { name: 'Search' }).click();

        await expect(options(page).filter({ hasText: 'offer.txt' })).toHaveCount(1);
    });
});
