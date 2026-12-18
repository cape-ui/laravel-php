import { expect, test } from '@playwright/test';

const table = (page) => page.locator('#invoices');

test.describe('Cape saved views on the Laravel adapter', () => {
    test.beforeEach(async ({ page }) => {
        await page.request.get('/e2e/start');
        await page.goto('/invoices.html');
        await expect(table(page)).toContainText('INV-1042');
    });

    test('saves the current filter as a view, keeps it, and opens it again', async ({ page }) => {
        await page.getByRole('combobox').first().click();
        await page.getByRole('option', { name: 'Open' }).click();
        await expect(table(page)).not.toContainText('INV-1042');

        await page.getByRole('button', { name: 'Views' }).click();
        await page.getByRole('menuitem', { name: 'Save view' }).click();
        await page.getByRole('textbox').last().fill('Open invoices');
        await page.keyboard.press('Enter');
        await expect(page.getByRole('button', { name: /Open invoices/ }).first()).toBeVisible();

        await page.goto('/invoices.html');
        await expect(table(page)).toContainText('INV-1042');
        await page.getByRole('button', { name: 'Views' }).click();
        await page.getByText('Open invoices').click();

        await expect(table(page)).not.toContainText('INV-1042');
        await expect(table(page)).toContainText('INV-1041');
    });
});
