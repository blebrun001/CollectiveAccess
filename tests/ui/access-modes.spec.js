const { test, expect } = require('@playwright/test');

// Run only against an isolated copy with fixtures 1=request, 2=SD, 3=open.
test.skip(process.env.ARCHIPHES_POLICY_FIXTURES !== '1', 'Requires isolated access-policy fixtures');

for (const fixture of [
  { id: 1, mode: 'request', small: 403, full: 403, download: 403 },
  { id: 2, mode: 'sd', small: 200, full: 403, download: 403 },
  { id: 3, mode: 'open', small: 200, full: 200, download: 200 },
]) {
  test(`${fixture.mode}: image and HD access`, async ({ page, request }) => {
    await page.goto(`/index.php/Detail/objects/${fixture.id}`);
    await expect(page.locator('.archiphes-detail-heading h1')).toBeVisible();
    const image = page.locator('.archiphes-detail-media img');
    if (fixture.mode === 'request') await expect(image).toHaveCount(0);
    else await expect(image).toHaveCount(1);
    const action = fixture.mode === 'open' ? 'Download HD' : fixture.mode === 'sd' ? 'Request image HD' : 'Request image';
    await expect(page.getByRole('link', { name: action, exact: true })).toBeVisible();
    await expect(page.locator('body')).not.toContainText('Vérification de la notice');
    for (const [size, status] of [['small', fixture.small], ['full', fixture.full]]) {
      const response = await request.get(`/index.php/ArchiphesMedia/Image/id/${fixture.id}/size/${size}`);
      expect(response.status()).toBe(status);
      if (status === 200) expect(response.headers()['content-type']).toMatch(/^image\//);
    }
    const download = await request.get(`/index.php/Detail/DownloadRepresentation/context/objects/id/${fixture.id}/representation_id/${fixture.id}/version/original`);
    expect(download.status()).toBe(fixture.download);
  });
}

test('direct files and bulk export are not accessible', async ({ request }) => {
  const direct = await request.get('/media/iphes_photo_public/images/0/18856_ca_object_representations_media_1_archiphes_public.jpg');
  expect(direct.status()).toBe(403);
  const bulk = await request.get('/index.php/Detail/DownloadMedia/object_id/1/version/original');
  expect(bulk.status()).toBe(403);
  for (const route of ['/index.php/Detail/SendShare', '/index.php/Detail/GetMediaOverlay/context/objects/id/1', '/index.php/Detail/GetMediaData/context/objects/id/1', '/index.php/Detail/GetMediaSidecarData/sidecar_id/1', '/service.php', '/service/index.php']) {
    expect((await request.get(route)).status(), route).toBe(403);
  }
});
