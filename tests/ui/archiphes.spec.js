const { test, expect } = require('@playwright/test');
const AxeBuilder = require('@axe-core/playwright').default;

const routes = {
  home: '/',
  search: '/index.php/MultiSearch/Index/reset/1',
  results: '/index.php/MultiSearch/Index/search/Atapuerca',
  detail: '/index.php/Detail/objects/1',
  contact: '/index.php/Contact/Form/table/ca_objects/id/1',
};

test('the primary navigation is available from the mobile menu', async ({ page }) => {
  await page.setViewportSize({ width: 375, height: 812 });
  await page.goto(routes.home);

  const toggle = page.getByRole('button', { name: 'Toggle primary navigation' });
  const navigation = page.locator('#archiphesPrimaryNavigation');
  await expect(toggle).toBeVisible();
  await expect(toggle).toHaveAttribute('aria-expanded', 'false');
  await expect(navigation.getByRole('link', { name: 'Search', exact: true })).toBeHidden();

  await toggle.click();

  await expect(toggle).toHaveAttribute('aria-expanded', 'true');
  await expect(navigation.getByRole('link', { name: 'Home', exact: true })).toBeVisible();
  await expect(navigation.getByRole('link', { name: 'Search', exact: true })).toBeVisible();
  await expect(navigation.getByRole('link', { name: 'About', exact: true })).toBeVisible();
  await expect(navigation.getByRole('link', { name: 'Home', exact: true })).toHaveAttribute('aria-current', 'page');
});

test('keyboard navigation exposes a visible focus indicator', async ({ page }) => {
  await page.setViewportSize({ width: 1440, height: 900 });
  await page.goto(routes.home);

  for (let index = 0; index < 10; index += 1) {
    await page.keyboard.press('Tab');
    const focus = await page.evaluate(() => {
      const element = document.activeElement;
      const style = window.getComputedStyle(element);
      return {
        tag: element.tagName,
        outlineStyle: style.outlineStyle,
        outlineWidth: style.outlineWidth,
        boxShadow: style.boxShadow,
      };
    });

    expect(focus.tag).not.toBe('BODY');
    expect(
      focus.outlineStyle !== 'none'
      || focus.outlineWidth !== '0px'
      || focus.boxShadow !== 'none',
    ).toBeTruthy();
  }
});

for (const width of [375, 768, 1024, 1440]) {
  test(`the main public pages do not overflow at ${width}px`, async ({ page }) => {
    await page.setViewportSize({ width, height: 900 });

    for (const route of [routes.home, routes.results, routes.detail, routes.contact]) {
      await page.goto(route);
      const dimensions = await page.evaluate(() => ({
        clientWidth: document.documentElement.clientWidth,
        scrollWidth: document.documentElement.scrollWidth,
      }));
      expect(dimensions.scrollWidth).toBeLessThanOrEqual(dimensions.clientWidth);
    }
  });
}

test('Atapuerca search results expose accessible, lazy-loaded photographs', async ({ page }) => {
  await page.goto(routes.results);

  await expect(page.getByRole('heading', { name: 'Search results for “atapuerca”' })).toBeVisible();
  await expect(page.locator('.archiphes-result-card').first()).toBeVisible();

  const images = await page.locator('.archiphes-result-card img').evaluateAll((elements) => (
    elements.map((image) => ({
      alt: image.getAttribute('alt'),
      decoding: image.getAttribute('decoding'),
      loading: image.getAttribute('loading'),
    }))
  ));
  expect(images.length).toBeGreaterThan(0);
  for (const image of images) {
    expect(image.alt).toBeTruthy();
    expect(image.decoding).toBe('async');
    expect(image.loading).toBe('lazy');
  }

  const imageLinkNames = await page.locator('.archiphes-result-card .archiphes-card-image').evaluateAll(
    (elements) => elements.map((link) => link.getAttribute('aria-label')),
  );
  expect(imageLinkNames.every(Boolean)).toBeTruthy();
});

test('the detail page presents context before media and keeps large actions', async ({ page }) => {
  await page.setViewportSize({ width: 375, height: 812 });
  await page.goto(routes.results);
  await page.locator('.archiphes-result-card h2 a').first().click();

  const sectionOrder = await page.locator('.archiphes-detail').evaluate((detail) => (
    Array.from(detail.children).map((element) => element.className)
  ));
  expect(sectionOrder).toEqual([
    'archiphes-detail-heading',
    'archiphes-detail-media',
    'archiphes-media-access',
    'archiphes-metadata',
  ]);

  const image = page.locator('.archiphes-detail-media img');
  await expect(image).toHaveAttribute('alt', /.+/);
  await expect(image).toHaveAttribute('decoding', 'async');

  const actionHeights = await page.locator('.archiphes-action').evaluateAll(
    (elements) => elements.map((element) => element.getBoundingClientRect().height),
  );
  expect(actionHeights.length).toBeGreaterThan(0);
  expect(actionHeights.every((height) => height >= 44)).toBeTruthy();

  await expect(page.locator('.archiphes-detail-results a')).toHaveAttribute(
    'aria-label',
    'Back to search results',
  );
  await expect(page.locator('.archiphes-detail-next a')).toHaveAttribute(
    'aria-label',
    'Next photograph',
  );
});

test('an empty search provides a recovery suggestion', async ({ page }) => {
  await page.goto('/index.php/MultiSearch/Index/search/NoSuchArchiphesRecord');
  await expect(page.locator('.archiphes-no-results')).toContainText(
    'No photographs found. Try another search.',
  );
});

test('a rejected HD request announces and associates the security error without sending mail', async ({
  page,
  request,
}) => {
  const mailpitURL = process.env.MAILPIT_API_URL || 'http://127.0.0.1:8025/api/v1/messages';
  const beforeResponse = await request.get(mailpitURL);
  expect(beforeResponse.ok()).toBeTruthy();
  const before = await beforeResponse.json();

  await page.goto(routes.contact);
  await page.getByLabel('Name *').fill('Accessibility test');
  await page.getByLabel('Email address *').fill('accessibility-test@example.com');
  await page.getByLabel('Intended use *').fill('Automated accessibility validation');
  await page.getByLabel('I accept the IPHES-CERCA conditions of use. *').check();
  await page.getByLabel(/Security question:/).fill('999');
  await page.getByRole('button', { name: 'Send request' }).click();

  const summary = page.locator('#archiphesFormErrors');
  await expect(summary).toBeVisible();
  await expect(summary).toBeFocused();
  await expect(summary).toHaveAttribute('role', 'alert');

  const security = page.locator('#security');
  await expect(security).toHaveAttribute('aria-invalid', 'true');
  await expect(security).toHaveAttribute('aria-describedby', 'securityError');
  await expect(page.locator('#securityError')).toBeVisible();
  await expect(page.getByRole('link', { name: 'IPHES-CERCA conditions of use' })).toBeVisible();

  const afterResponse = await request.get(mailpitURL);
  expect(afterResponse.ok()).toBeTruthy();
  const after = await afterResponse.json();
  expect(after.total).toBe(before.total);
});

for (const [name, route] of Object.entries(routes)) {
  test(`${name} has no serious or critical axe violations`, async ({ page }) => {
    await page.goto(route);
    const results = await new AxeBuilder({ page })
      .include('nav')
      .include('#main')
      .include('#footer')
      .analyze();
    const blocking = results.violations.filter(
      (violation) => violation.impact === 'serious' || violation.impact === 'critical',
    );
    expect(blocking).toEqual([]);
  });
}
