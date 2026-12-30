import { test, expect, type Page } from '@playwright/test';

async function stubApi(page: Page) {
  await page.route('**/api/ai-finops/**', async (route) => {
    const url = route.request().url();
    const json = (data: unknown) => route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify(data) });

    if (url.includes('/routing/rules')) return json({ data: [] });
    if (url.includes('/routing/quality-scores')) return json({ enabled: false, scores: {} });
    if (url.includes('/routing/simulate')) {
      return json({
        recommended: 'gpt-5.1-mini',
        min_quality: null,
        candidates: [{ model: 'gpt-5.1-mini', cost_metric: 0.000004, quality: null, eligible: true }],
      });
    }
    return json({ data: [] });
  });
}

test.describe('Cost-aware routing screen', () => {
  test('states that recommendations are advisory and FinOps does not fail over', async ({ page }) => {
    await stubApi(page);
    await page.goto('/routing');

    await expect(page.getByText(/FinOps does not execute or control failover/i)).toBeVisible();
    await expect(page.getByText(/laravel\/ai may/i)).toBeVisible();
    await expect(page.getByText(/FinOps does not fail over/i)).toBeVisible();

    await page.getByLabel('Candidates').fill('gpt-5.1, gpt-5.1-mini');
    await page.getByRole('button', { name: 'Recommend' }).click();

    await expect(page.getByTestId('routing-result')).toBeVisible();
    await expect(page.getByText('gpt-5.1-mini ★')).toBeVisible();
  });
});
