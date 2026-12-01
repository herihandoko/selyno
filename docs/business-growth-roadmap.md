# Business Growth & Marketing — approved scope
All integrations optional; free/free-tier only, no paid advertising or automatic upgrades. Preserve v1.9.11 baseline.

| Version | Scope |
|---|---|
| 2.3.1 | GTM, Clarity, optional Meta and LinkedIn tags, consent |
| 2.3.2 | UTM tracking and lead attribution |
| 2.3.3 | CRM, sales pipeline and revenue tracking |
| 2.3.4 | Business intelligence dashboard |
| 2.3.5 | Brevo SMTP and email automation |
| 2.3.6 | Bing Webmaster, IndexNow and GEO |
| 2.3.7 | Cloudflare Turnstile and security |
| 2.3.8 | System health and application monitoring |
| 2.4 | Cumulative audit, runtime, security, UAT |
| 3.0 | Production launch |

## 2.3.1 configuration
Website Config > Marketing Integrations. New toggles default off. GTM takes precedence over direct GA4; configure GA4 inside GTM with custom event triggers page_view, view_item, demo_click, generate_lead. Disable automatic page views and enhanced measurement where inappropriate; do not configure advertising tags inside GTM in this release. GTM container must be trusted and reviewed before activation. Direct Meta and LinkedIn tags only load with advertising consent, currently page views only. Clarity loads with analytics consent; inquiry form marked for masking. Configure strict masking in Clarity and verify recordings before launch. No arbitrary JS field. No PII in explicit GA events; third-party scripts may collect URLs, cookies and device data; verify vendor settings, avoid sensitive query strings, and publish privacy disclosures. Consent preferences versioned locally; old GA-only choice not reused. Withdrawal reloads page to stop future script loading, does not erase vendor cookies or historical data. Review cookie cleanup and vendor consent APIs in v2.4. If storage unavailable, do not start new trackers. Do not enable on staging with real personal data. No provider accounts created or quotas verified. No runtime tests yet.

## v2.4 acceptance
Verify no tracking requests before consent; independent analytics/advertising choices; reload persistence and withdrawal; GA4 direct vs GTM exclusive; GTM event mapping and no duplicate page views; Clarity masking including validation errors; Meta/LinkedIn page views; keyboard/mobile consent UI; no PII in network requests; blocked scripts and storage failure; migration rollback and RBAC. Pending v2.3 audit items remain in v2.4.
