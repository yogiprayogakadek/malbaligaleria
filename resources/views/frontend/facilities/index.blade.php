<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facilities | Mal Bali Galeria</title>
    <meta name="description" content="Visitor facilities available at Mal Bali Galeria, including their location and service information.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Facilities | Mal Bali Galeria">
    <meta property="og:description" content="Find visitor facilities and their locations at Mal Bali Galeria.">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/landing_v2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/facilities.css') }}">
</head>
<body class="gallery-page facilities-page">
    <a class="skip-link" href="#main-content">Skip to facilities</a>
    @include('frontend.partials._page_loader', ['text' => 'LOADING FACILITIES...'])

    <div class="gallery-main">
        @include('frontend.partials._dark_mode_toggle')
        @include('frontend.partials.announcement_banner')

        <header>
            <div class="header-left">
                <a href="{{ url('/') }}" class="header-logo-link header-logo-circle">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="MBG Logo" width="40" height="30">
                </a>
            </div>
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('assets/images/default/mbg.png') }}" alt="Mal Bali Galeria"
                        class="header-main-logo" width="184" height="45">
                </a>
            </div>
            <button class="menu-btn" id="menuBtn" type="button" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </header>

        @include('frontend.partials._sidebar')

        <main id="main-content">
            <section class="promo-hero-banner" aria-labelledby="facilities-title">
                <div class="promo-hero-content reveal">
                    <h1 class="promo-hero-title" id="facilities-title">Facilities</h1>
                    <p class="promo-hero-subtitle">Services available to make your visit more comfortable.</p>
                    <a href="{{ route('frontend.landing') }}" class="promo-hero-back">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Back to Home
                    </a>
                </div>
            </section>

            <section class="gallery-grid-container" aria-label="Available facilities">
                @if ($facilities->isEmpty())
                    <div class="facilities-empty reveal">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 19V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v11M8 6V4h8v2M3 19h18M8 11h8M8 15h5" />
                        </svg>
                        <h2>Facility information is being prepared</h2>
                        <p>Please check this page again soon for service details and locations.</p>
                    </div>
                @else
                    <div class="gallery-grid facilities-grid" style="--desktop-columns: 3">
                        @foreach ($facilities as $facility)
                            <article class="facility-card reveal">
                                <div class="gallery-item facility-image">
                                    <img src="{{ asset('storage/' . $facility->image_path) }}"
                                        alt="{{ $facility->name }} at Mal Bali Galeria" width="720" height="720"
                                        loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                                        @if($loop->first) fetchpriority="high" @endif>
                                    <div class="gallery-overlay" aria-hidden="true">
                                        <div class="gallery-caption">
                                            <h2>{{ $facility->name }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="facility-details">
                                    <h2>{{ $facility->name }}</h2>
                                    @if ($facility->caption)
                                        <p class="facility-caption">{{ $facility->caption }}</p>
                                    @endif
                                    @if ($facility->location)
                                        <p class="facility-location">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                            <span>{{ $facility->location }}</span>
                                        </p>
                                    @endif
                                    @if ($facility->description)
                                        <p class="facility-description">{{ $facility->description }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </main>
    </div>

    @include('frontend.partials.footer_v2', ['disableFooterVisitorScript' => true])
    <script src="{{ asset('assets/frontend/js/facilities.js') }}" defer></script>
</body>
</html>
