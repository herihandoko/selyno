"""Run with local HTTP server on port 8765 and Playwright Chromium installed."""
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    browser=p.chromium.launch(args=['--no-sandbox'],timeout=15000)
    for width in (390,768,1440):
        page=browser.new_page(viewport={'width':width,'height':900})
        page.route('https://fonts.googleapis.com/**',lambda r:r.abort())
        for name in ('index','login','products','cms'):
            page.goto(f'http://localhost:8765/preview/{name}.html',wait_until='domcontentloaded',timeout=15000)
            assert page.locator('h1').count(),name
            assert page.evaluate('document.documentElement.scrollWidth <= innerWidth + 2'),(name,width,'overflow')
        page.goto('http://localhost:8765/preview/index.html',wait_until='domcontentloaded')
        if width<=760: page.locator('.menu-toggle').click()
        page.locator('.qa-products summary').click()
        assert page.locator('.qa-mega a').first.is_visible()
        page.keyboard.press('Escape')
        assert not page.locator('.qa-products').evaluate('(e)=>e.open')
        page.close()
    browser.close()
print('Responsive smoke tests passed')
