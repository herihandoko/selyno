from playwright.sync_api import sync_playwright
from pathlib import Path
import os
root=Path(__file__).resolve().parents[1]
with sync_playwright() as p:
 browser=p.chromium.launch(executable_path=os.environ.get('CHROMIUM_PATH') or None,args=['--no-sandbox'])
 page=browser.new_page(viewport={'width':390,'height':844}); errors=[];page.on('pageerror',lambda e:errors.append(str(e)))
 for file in sorted((root/'preview').glob('app-*.html')):
  page.goto(os.environ.get('BASE_URL','http://127.0.0.1:8765')+'/preview/'+file.name);page.locator('#rows tr').first.wait_for();page.locator('#language').select_option('id');page.locator('#theme-selector').select_option('light');assert page.locator('html').get_attribute('data-theme')=='light';page.locator('#add').click();page.locator('#name').fill('QA sample');page.locator('#form button.primary').click();page.locator('#search').fill('QA sample');assert page.locator('#rows tr').count()==1;page.locator('#rows button').click();assert 'QA sample' in page.locator('#rows').inner_text();print('PASS',file.name)
 assert not errors,errors
 browser.close()
