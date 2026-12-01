# SELYNO Labs UI v1.1
Open preview/index.html in a browser. Eleven linked pages; no server needed. Forms are demo-only; no credentials or settings are stored. Pricing is illustrative.

Laravel: copy laravel/public and laravel/resources into your Laravel project, then merge docs/routes.php.txt into routes/web.php (avoid duplicate routes). This is Blade + CSS + JS, not Livewire components yet. No database or authentication required. Do not expose demo routes as real account pages. Google Fonts requires internet; fallback fonts work offline.

## v1.2
12 proposed products; Monitor is an MVP candidate, all others concepts. Brand icon cropped from the previously generated brand board, not a vector master. Static prototype only; no database.

## v1.3
Transparent vector logo, three featured products on homepage, 12 searchable catalog entries with SVG concept thumbnails, EN/ID client-side language switch. No database. Thumbnails are illustrative, not screenshots. Translation covers main visible copy; some demo messages and metadata remain English. Browser/Laravel runtime not tested.

## v1.4
Marketplace: category filters, bilingual search, result count, empty state, larger thumbnails. All products remain concepts; Monitor has a prototype. No live availability is implied.


## v1.5
12 individual product landing pages, bilingual content, expandable feature previews and FAQ. Pricing intentionally unconfirmed. Open preview/products.html. Laravel routes are in docs/routes.php.txt. No live product functionality.

## v1.6
Open preview/design-system.html for the interactive UI kit. Shared CSS tokens and ds-* classes; demo form, native dialog, toast, navigation, table, loading and empty states. No persistence. Laravel route /design-system. Not Livewire yet.

## v1.7
Livewire 3 catalog and six reusable Blade components. See docs/livewire-integration.md. Existing static previews unchanged. No database.

## v1.8 Application previews
Open preview/app-monitor.html, app-flow.html or app-media.html. Search, add and simulate rows in memory. Language is saved locally when available. Metrics and diagrams are illustrative; no actual processing. Laravel views use vanilla JS, not Livewire. Merge the new routes.

## v1.9
Nine additional application previews, shared app navigation, theme selector (dark/light/system), shared language preference, and Playwright smoke test. Dark remains default. Light theme is preliminary on legacy marketing pages. App interactions are simulated JavaScript, not Livewire. Existing Livewire catalog is retained.

Run from this directory: `python -m http.server 8765`, then in another terminal `pip install playwright`, `python -m playwright install chromium`, `python tests/test_ui.py`. Browser execution in the build environment was blocked by administrator policy; no browser pass is claimed. Laravel runtime and full translation/contrast review remain outstanding.

## v1.9.1
Login and register: responsive split-screen, reused homepage hero, password visibility, EN/ID and theme controls. Demo only.

## v1.9.2 — Authentication demo
Login → forgot-password → reset-password → password-success → login. Register → verify-email (code 123456) → dashboard. All flows are local simulations; no credentials stored, no email sent, no authentication. Remember me is visual only.

## v1.9.3
Open preview/onboarding.html or verify demo email code 123456. Five-step onboarding, 12 product thumbnails, bilingual UI and demo plan selection. Workspace name is passed to dashboard using sessionStorage. No actual activation, pricing, billing or authentication. Laravel route: /preview/onboarding.

## v1.9.7
See [SEO and content preview](docs/content-seo-preview.md).

## v1.9.8 — Public website preview
Run `python3 -m http.server 8765` from this directory. Open `/preview/index.html` and `/preview/cms.html#Products` on the same origin. Before CMS inventory is saved, sample concepts appear. Once saved, only Published products appear; homepage shows up to three Featured products. Blog and static pages read Published CMS entries. New products use product.html?slug=... . Privacy and terms are draft placeholders. Local storage is not production publishing. Public pages are noindex. CMS metadata is partially reflected client-side only. Blade runtime and server-side SEO remain future work. No real contact details should be entered. Legacy Blade templates are retained, not synchronized with the new public preview.

## v1.9.9
Human-centered homepage and admin authentication preview. See docs/human-ui.md.

## v1.9.9.1
See docs/design-fidelity.md.

## v1.9.10
See docs/brand-finalization.md.

## v1.9.11
See [final QA notes](docs/final-qa.md). Browser acceptance remains pending.
