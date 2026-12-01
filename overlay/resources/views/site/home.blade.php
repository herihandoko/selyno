@extends('site.layout')
@section('main')
<main id="top">
<section class="hero section-wrap fidelity-hero"><div class="hero-copy"><div class="eyebrow"><span class="pulse-dot"></span> SOFTWARE PRODUCT STUDIO</div><h1>{{ $l($config,'hero_title') }}<br/><span class="gradient-text">{{ $l($config,'hero_accent') }}</span></h1><p class="hero-lead">{{ $l($config,'hero_subtitle') }}</p><div class="hero-actions"><a class="button button-primary" href="{{ $path('/products') }}">{{ $l($config,'primary_cta') }} <span>→</span></a><a class="button fidelity-secondary" href="{{ $path('/products') }}#catalog">▷ {{ $l($config,'secondary_cta') }}</a></div></div>
<div class="hero-visual human-hero"><img alt="{{ $l($config,'hero_alt') ?: $t('Professional working at a laptop','Profesional bekerja dengan laptop') }}" fetchpriority="high" height="960" src="{{ $media->resolve($config->hero_image,'images/human-workspace.webp') }}" width="1440"/><div class="human-card one">Workflow Automation<strong class="workflow-steps"><b>▷</b> → <b>&lt;/&gt;</b> → <b>✓</b></strong><small>Illustrative workflow</small></div><div class="human-card two">Uptime Monitor<strong>99.98%</strong><svg aria-hidden="true" viewbox="0 0 110 28"><path d="M0 23L15 18 27 21 42 10 56 15 70 5 85 13 110 2" fill="none" stroke="#38bdf8" stroke-width="2"></path></svg><small>Sample data</small></div><div class="human-card three"><b>✓</b> <strong>Task Completed</strong><small>Sample report generated</small></div></div></section>
<section class="section-wrap products-section" id="products"><div class="section-heading"><div><div class="eyebrow">THE PRODUCT LINEUP</div><h2>Small tools. Meaningful impact.</h2></div><p>Purpose-built software for the everyday bottlenecks that slow teams down.</p></div><div class="product-grid">@forelse($featured as $p) @include('site.card',['homeCard'=>true]) @empty <p>{{ $t('Products will be announced soon.','Produk akan segera diumumkan.') }}</p> @endforelse</div><div class="catalog-cta"><a class="button button-primary" href="{{ $path('/products') }}">Explore Products</a></div></section>
<section class="premium-approach" id="approach">

    <div class="approach-heading">

        <div class="approach-eyebrow">
            <span class="approach-dot"></span>
            {{ $t('OUR APPROACH', 'PENDEKATAN KAMI') }}
        </div>

        <h2>
            {{ $t('Less complexity.', 'Lebih sederhana.') }}
            <br>
            <span class="gradient-text">
                {{ $t('More progress.', 'Lebih banyak kemajuan.') }}
            </span>
        </h2>

        <p>
            {{ $t(
                'Great software should feel like a weight lifted, not another thing to manage.',
                'Software yang baik seharusnya meringankan pekerjaan, bukan menambah beban.'
            ) }}
        </p>

    </div>

    <div class="approach-grid">

        <article class="approach-card">

            <div class="approach-card-header">
                <div class="approach-icon icon-blue">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="2"/>
                        <rect x="14" y="14" width="7" height="7" rx="2"/>
                        <path d="M6.5 10v7.5H14M10 6.5h7.5V14"/>
                    </svg>
                </div>
                <span class="approach-number">01</span>
            </div>

            <h3>
                {{ $t('Start with the friction', 'Mulai dari hambatan') }}
            </h3>

            <p>
                {{ $t(
                    'We look for repetitive tasks and awkward handoffs worth simplifying.',
                    'Kami mencari pekerjaan berulang dan alur kerja yang perlu disederhanakan.'
                ) }}
            </p>

        </article>

        <article class="approach-card">

            <div class="approach-card-header">
                <div class="approach-icon icon-purple">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round"
                         aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <circle cx="12" cy="12" r="5"/>
                        <circle cx="12" cy="12" r="1"/>
                    </svg>
                </div>
                <span class="approach-number">02</span>
            </div>

            <h3>
                {{ $t('Keep it focused', 'Tetap fokus') }}
            </h3>

            <p>
                {{ $t(
                    'Every feature earns its place. Clear interfaces beat feature overload.',
                    'Setiap fitur memiliki tujuan. Antarmuka yang jelas lebih baik daripada fitur berlebihan.'
                ) }}
            </p>

        </article>

        <article class="approach-card">

            <div class="approach-card-header">
                <div class="approach-icon icon-indigo">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="m3 17 6-6 4 4 8-8"/>
                        <path d="M15 7h6v6"/>
                    </svg>
                </div>
                <span class="approach-number">03</span>
            </div>

            <h3>
                {{ $t('Improve continuously', 'Terus berkembang') }}
            </h3>

            <p>
                {{ $t(
                    'Useful products grow through feedback, reliability, and thoughtful iteration.',
                    'Produk yang bermanfaat berkembang melalui masukan, keandalan, dan perbaikan berkelanjutan.'
                ) }}
            </p>

        </article>

    </div>

</section>
<section class="closing-section section-wrap premium-cta" id="about">

    <div class="closing-orb" aria-hidden="true"></div>

    <div class="eyebrow">
        <span class="cta-dot"></span>
        {{ $t(
            'A SMALL STUDIO WITH A CLEAR PURPOSE',
            'STUDIO KECIL DENGAN TUJUAN YANG JELAS'
        ) }}
    </div>

    <h2>
        {{ $t('Make room for', 'Buka ruang untuk') }}
        <br>
        <span class="gradient-text">
            {{ $t('better work.', 'pekerjaan lebih baik.') }}
        </span>
    </h2>

    <p>
        {{ $t(
            "Have a workflow worth improving? We'd love to hear what gets in your way.",
            'Punya alur kerja yang ingin ditingkatkan? Kami siap mendengarkan kebutuhan Anda.'
        ) }}
    </p>

    <div class="premium-cta-actions">
        <a class="button button-primary"
           href="{{ $path('/contact') }}">
            {{ $t("Let's Talk", 'Hubungi Kami') }} →
        </a>

        <a class="button premium-cta-secondary"
           href="{{ $path('/products') }}">
            {{ $t('Explore Products', 'Jelajahi Produk') }}
        </a>
    </div>

    <div class="premium-cta-tagline">
        BUILD SMARTER. WORK BETTER.
    </div>

</section>
</main>
@endsection
