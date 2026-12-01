# Architecture Decisions

## ADR-001: Modular Monolith
Use Laravel Modular Monolith for the shared platform MVP. Avoid microservices until independently deployable services are justified by scale or team boundaries.

## ADR-002: Shared Platform Database
Identity, organizations, catalog, pricing, subscriptions, billing, entitlements, licenses, and usage metadata use the shared platform database. Product-specific data may be isolated in a product database.

## ADR-003: Livewire
Use Livewire for server-driven interactive UI, Blade for templates, Tailwind CSS for styling, and Alpine.js only where lightweight browser interaction is useful.

## ADR-004: Docker Compose
Use Docker Compose for local development and initial single-VPS deployment. Production hardening is required before public launch.

## ADR-005: Entitlement Authority
The platform is the source of truth for product access. Products validate entitlements through authenticated server-to-server requests or a short-lived secure cache.
