const { test, expect } = require('@playwright/test');
const BASE_URL = 'http://localhost:8000/pages';

test.describe('Интеграционное тестирование VideoLA', () => {

    test('Главная страница загружается и содержит видео', async ({ page }) => {
        await page.goto(`${BASE_URL}/index.php`);
        await expect(page).toHaveTitle(/ВидеоХостинг/);
        const heading = page.locator('h1.ttl'); 
        await expect(heading).toHaveText('Последние видео');
    });

    test('Валидация формы регистрации (пустые поля)', async ({ page }) => {
        await page.goto(`${BASE_URL}/register.php`);
        await page.click('button[type="submit"]');
        await expect(page).toHaveURL(/register.php/);
    });

    test('Вход в аккаунт с неверным паролем', async ({ page }) => {
        await page.goto(`${BASE_URL}/login.php`);
        await page.fill('#login', 'admin');
        await page.fill('#pass', 'wrong_password_123');
        await page.click('button[type="submit"]');

        await page.waitForTimeout(1000); 
        
        await expect(page).toHaveURL(/login.php/);
    });

        test('Успешный вход и переход в личный кабинет (для админа)', async ({ page }) => {
        await page.goto(`${BASE_URL}/login.php`);
        
        await page.fill('#login', 'admin');
        await page.fill('#pass', 'oiSD$83s4Fda23d_S23'); 
        await page.click('button[type="submit"]');

        await page.waitForNavigation();

        await expect(page).toHaveURL(/admin.php/);
        const adminTitle = page.locator('#admin-title');
        await expect(adminTitle).toBeVisible();
    });

    test('Страница просмотра видео содержит плеер', async ({ page }) => {
   
        await page.goto(`${BASE_URL}/video.php?id=1`);
        const videoPlayer = page.locator('video.player-vid');
        await expect(videoPlayer).toBeVisible();     
        const likeBtn = page.locator('#btn-like');
        await expect(likeBtn).toBeVisible();
    });
});