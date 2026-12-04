const { test, expect } = require('@playwright/test');

const BASE_URL = 'http://localhost:8000/pages';

test.describe('Функциональное тестирование VideoLA', () => {

    test.beforeEach(async ({ page }) => {
        await page.goto(`${BASE_URL}/login.php`);
        await page.fill('#login', 'admin');
        await page.fill('#pass', 'oiSD$83s4Fda23d_S23');
        await page.click('button[type="submit"]');
        await page.waitForNavigation();
    });

    test('Работа поиска видео в шапке', async ({ page }) => {
        await page.goto(`${BASE_URL}/index.php`);
        await page.fill('input[name="q"]', 'природа');
        await page.click('.srch-btn');
        await expect(page).toHaveURL(/q=/);
    });

    test('Работа фильтра в таблице "Мои видео"', async ({ page }) => {
        await page.goto(`${BASE_URL}/my-videos.php`);
        const searchInput = page.locator('#video-search');
        await expect(searchInput).toBeVisible();
        await searchInput.fill('несуществующее_видео_123');
        await page.waitForTimeout(500);
        const visibleRows = page.locator('#video-table-body tr:visible');
        await expect(visibleRows).toHaveCount(0);
    });

    test('Проверка наличия кнопки загрузки видео', async ({ page }) => {
        await page.goto(`${BASE_URL}/upload.php`);
        const titleInput = page.locator('#title');
        const saveBtn = page.locator('.btn-studio');
        await expect(titleInput).toBeVisible();
        await expect(saveBtn).toBeVisible();
    });

    test('Валидация пустой формы загрузки видео', async ({ page }) => {
        await page.goto(`${BASE_URL}/upload.php`);
        await page.click('.btn-studio');
        await expect(page).toHaveURL(/upload.php/);
    });

    test('Кнопка "Лайк" на странице видео', async ({ page }) => {
        await page.goto(`${BASE_URL}/video.php?id=1`);
        const likeBtn = page.locator('#btn-like');
        const likesCount = page.locator('#likes');
        const initialLikes = await likesCount.textContent();
        await likeBtn.click();
        await page.waitForTimeout(1000);
        const newLikes = await likesCount.textContent();
        expect(Number(newLikes)).toBeGreaterThanOrEqual(Number(initialLikes));
    });

});