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
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/landing_v2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/facilities.css') }}">
</head>
<body class="facilities-page">
    <a class="skip-link" href="#main-content">Skip to facilities</a>
    @include('frontend.partials._page_loader', ['text' => 'LOADING FACILITIES...'])
    @include('frontend.partials._dark_mode_toggle')
    @include('frontend.partials.announcement_banner')
    @include('frontend.partials._header')
    @include('frontend.partials._sidebar')

    <main id="main-content">
        <section class="facilities-hero" aria-labelledby="facilities-title">
            <div class="facilities-shell">
                <h1 id="facilities-title">Facilities</h1>
                <p>Services available to make your visit more comfortable.</p>
            </div>
        </section>

        <section class="facilities-section" aria-label="Available facilities">
            <div class="facilities-shell">
                @if ($facilities->isEmpty())
                    <div class="facilities-empty">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 19V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v11M8 6V4h8v2M3 19h18M8 11h8M8 15h5" />
                        </svg>
                        <h2>Facility information is being prepared</h2>
                        <p>Please check this page again soon for service details and locations.</p>
                    </div>
                @else
                    <div class="facilities-grid">
                        @foreach ($facilities as $facility)
                            <article class="facility-card">
                                <img src="{{ asset('storage/' . $facility->image_path) }}"
                                    alt="{{ $facility->name }} at Mal Bali Galeria" width="720" height="480"
                                    loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                                    @if($loop->first) fetchpriority="high" @endif>
                                <div class="facility-card-body">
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
            </div>
        </section>
    </main>

    @include('frontend.partials.footer_v2')
    <script src="{{ asset('assets/frontend/js/facilities.js') }}" defer></script>
</body>
</html>
