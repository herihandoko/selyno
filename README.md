# SELYNO Labs v2.0.0 — backend foundation
Development scaffold, not a tested production application. Laravel 12 / Filament 4 selected as compatible major-version targets; dependency resolution not tested. Docker and Composer unavailable in authoring environment.

## Setup
1. Copy `.env.docker.example` to `.env`, set unique DB passwords. Check DB_HOST=mysql, DB_PORT=3306, REDIS_HOST=redis, APP_URL=http://localhost:8080. Use local development only.
2. Run `bash scripts/bootstrap.sh` from a fresh directory. It creates Laravel, installs Filament, applies overlay, migrates, seeds draft products, and prompts for admin credentials. Do not run over an existing customized application: overlay replaces files.
3. Open http://localhost:8080/admin. Public website is not yet integrated; use `python3 -m http.server 8765 --directory design-baseline` and open /preview/index.html for frozen UI.

## Scope
Categories, products, pages, articles, site settings and leads schema/models and Filament resource scaffolds. Admin boolean access gate only; editor/sales permissions deferred. Lead creation/notifications deferred; no public form backend. Filament default login, custom approved login integration pending. Product media thumbnail only; galleries, features, FAQ, SEO redirects, navigation and homepage dedicated resources pending. No checkout or customer accounts. No runtime, migration, browser or dependency verification. PHP syntax lint only. Existing CI workflow requires review before use.

## v2.0.1 update
See docs/runtime-validation.md. Fresh bootstrap only; explicit MySQL/Redis environment, Redis health check, pcntl extension, queue startup and smoke checks. Run `bash scripts/validate-runtime.sh` after installation. Runtime remains unverified. The frozen design baseline is unchanged.

## v2.0.2 — Admin authentication
Fresh install: follow bootstrap instructions. Custom login: `/login`; Filament `/admin/login` remains its native fallback. Custom login shares the default web guard with Filament. Password reset uses Laravel broker and configured mail transport; configure MAIL_* in root .env (local log mail is not actual delivery). No public registration. Existing installs: back up first, copy only new controller, routes/selyno-auth.php and resources/views/auth/admin.blade.php from overlay to src, append `require __DIR__.'/selyno-auth.php';` once to src/routes/web.php, then clear caches. Do not rerun bootstrap or overwrite existing database. English labels only. No browser, Docker or Composer runtime verification.

## v2.0.3 — RBAC
Fresh installation only. Bootstrap installs Spatie permission v6, publishes its migrations, registers explicit policies and seeds three roles. `is_admin` remains a separate staff eligibility flag. Super-admin can manage content/settings and leads; editor can manage content; sales can view/update leads. Users, roles and permissions are read-only CMS lists; account provisioning is via CLI, not unrestricted role editing. No blanket Gate bypass. Use `docker compose exec app php artisan selyno:staff editor` or `sales` to provision staff. `selyno:admin` provisions a super-admin. Do not run bootstrap against existing data. Existing installations require a reviewed migration and explicit role assignment to trusted administrators before enabling new policies; no automatic promotion of existing users. Runtime smoke tests deferred to v2.4 per owner request; run `bash scripts/validate-runtime.sh` then. Dependency resolution, policy enforcement and Filament runtime remain unverified. Media/SEO dedicated resources and activity logs remain pending. Lead contact, product and consent fields are disabled and excluded from form dehydration; server-side tampering tests remain pending. Native Filament login remains a fallback. Frozen design unchanged.

## v2.0.4
See docs/product-management.md for catalog changes and limitations.

## v2.0.5 — Media Library & Product Features
Adds media_assets and product_screenshots tables, reusable gallery image selection, bilingual alt text and captions, ordered gallery, JSON feature/benefit/FAQ repeaters and video URL. Super-admin and editor receive media CRUD permissions. Existing product thumbnail/banner/icon uploads remain separate. Media files are immutable after upload; deleting a media record does not delete the physical file. Referenced media cannot be deleted (foreign key). No public rendering or video embedding yet. Existing installation: back up first, apply overlay changes, migrate and run RbacSeeder (resets seeded role permissions); fresh install uses bootstrap. Runtime and upload validation deferred to v2.4. Public rendering must escape content and validate video provider before embedding.

## v2.0.6
See docs/content-management.md for pages/blog, taxonomy, scheduling and limitations. Runtime testing deferred to v2.4.

## v2.0.7
See docs/website-settings.md. Typed website configuration, navigation and redirect CRUD source; public integration pending.

## v2.0.8
See docs/cms-integration.md. Runtime QA deferred to v2.4.

## v2.1
See docs/dynamic-website.md. Public site routes and database-backed Blade/Livewire views added. Runtime QA deferred.

## v2.2
Product inquiry and queued admin notification: see docs/lead-submission.md. Runtime testing deferred to v2.4.

## v2.3 SEO & Analytics
See docs/seo-analytics.md. Indexing remains disabled until launch approval.

## v2.3.1 Marketing integrations
See [Business Growth roadmap](docs/business-growth-roadmap.md). All new tags default disabled. Runtime validation deferred to v2.4.

## v2.3.2
See docs/lead-attribution.md for consent-aware UTM tracking and CMS builder. Runtime deferred to v2.4.

## v2.3.3
CRM fields and follow-up history: see docs/sales-pipeline.md. Runtime deferred.

## v2.3.4
Business Intelligence page, cohort reporting, currency-separated sales, current follow-up counts, recurring IDR target and converted-deal CSV. See docs/business-intelligence.md. Runtime deferred.

## v2.3.5
See docs/email-automation.md for SMTP configuration, scheduler and limitations.

## v2.3.6
See docs/search-discoverability.md for Bing, IndexNow and crawler controls.

## v2.3.7
See [security integration](docs/security-integration.md).

## v2.3.8
Native system health dashboard, readiness endpoint and scheduler/queue heartbeats. See docs/system-health.md. Runtime validation deferred to v2.4.
