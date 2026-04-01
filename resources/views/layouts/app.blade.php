<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- SEO Meta Tags --}}
    <title>{{ $seo['title'] ?? 'Agriturismo Leanza La Baita – Nebrodi, Sicilia' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Agriturismo Leanza La Baita nei Monti Nebrodi, Sicilia. Cucina tipica, alloggi rustici, trekking e natura a 1000m di altitudine.' }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? 'agriturismo nebrodi, sicilia, baita, montagna' }}">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Agriturismo Leanza La Baita">
    @if(isset($seo['canonical']))
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seo['title'] ?? 'Agriturismo Leanza La Baita' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'Agriturismo Leanza La Baita nei Monti Nebrodi, Sicilia.' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url('/') }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:locale" content="it_IT">
    <meta property="og:site_name" content="Agriturismo Leanza La Baita">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'Agriturismo Leanza La Baita' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? 'Agriturismo Leanza La Baita nei Monti Nebrodi, Sicilia.' }}">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">

    {{-- Schema.org structured data --}}
    <script type="application/ld+json">
    @verbatim
    {
        "@context": "https://schema.org",
        "@type": "LodgingBusiness",
        "name": "Agriturismo Leanza La Baita",
        "description": "Agriturismo a conduzione familiare nei Monti Nebrodi, la baita più alta della Sicilia a 1000m di altitudine.",
    @endverbatim
        "url": "{{ url('/') }}",
    @verbatim
        "telephone": "+39 320 86 87 666",
        "email": "leanzaturismorurale@gmail.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Contrada Sciammo, SS.120 km 152",
            "postalCode": "98033",
            "addressLocality": "Cesaro",
            "addressRegion": "Messina",
            "addressCountry": "IT"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "37.8369",
            "longitude": "14.6958"
        },
        "priceRange": "€€",
        "servesCuisine": "Cucina Siciliana Tradizionale",
        "amenityFeature": ["Trekking", "Mountain Bike", "Ristorante", "Camere"],
        "sameAs": [
            "https://www.facebook.com/turismorurale.leanza"
        ]
    }
    @endverbatim
    </script>

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Lato:wght@300;400;700&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- AOS Animation --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    @stack('head')
</head>
<body>

    {{-- Cookie Banner --}}
    <div id="cookie-banner" class="cookie-banner" style="display:none;">
        <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
            <p class="mb-0">
                <i class="bi bi-shield-check me-2"></i>
                Utilizziamo i cookie per migliorare la tua esperienza sul sito. Continuando la navigazione accetti la nostra
                <a href="#" class="text-warning">Privacy Policy</a>.
            </p>
            <button id="cookie-accept" class="btn btn-warning btn-sm fw-bold">Accetto</button>
        </div>
    </div>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-script">Agriturismo</span>
                <span class="brand-main">Leanza La Baita</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarMain" aria-controls="navbarMain"
                    aria-expanded="false" aria-label="Apri menu">
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('chi-siamo') ? 'active' : '' }}" href="{{ route('chi-siamo') }}">Chi Siamo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('alloggi') ? 'active' : '' }}" href="{{ route('alloggi') }}">Alloggi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ristorante') ? 'active' : '' }}" href="{{ route('ristorante') }}">Ristorante</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attivita') ? 'active' : '' }}" href="{{ route('attivita') }}">Attività</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galleria') ? 'active' : '' }}" href="{{ route('galleria') }}">Galleria</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-cta-nav" href="{{ route('contatti') }}">
                            <i class="bi bi-calendar-check me-1"></i>Prenota
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer-main">
        <div class="footer-top">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-4" data-aos="fade-up">
                        <div class="footer-brand mb-4">
                            <span class="brand-script d-block">Agriturismo</span>
                            <span class="brand-main-footer">Leanza La Baita</span>
                        </div>
                        <p class="footer-tagline">Dove Natura e Sapori<br>Diventano Vacanza</p>
                        <p class="footer-desc mt-3">La baita più alta della Sicilia, immersa tra i boschi dei Monti Nebrodi a 1000m di altitudine.</p>
                        <div class="social-links mt-4">
                            <a href="https://www.facebook.com/turismorurale.leanza" target="_blank" rel="noopener" class="social-link" aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://wa.me/393208687666" target="_blank" rel="noopener" class="social-link" aria-label="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="social-link" aria-label="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6" data-aos="fade-up" data-aos-delay="100">
                        <h6 class="footer-heading">Navigazione</h6>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('chi-siamo') }}">Chi Siamo</a></li>
                            <li><a href="{{ route('alloggi') }}">Alloggi</a></li>
                            <li><a href="{{ route('ristorante') }}">Ristorante</a></li>
                            <li><a href="{{ route('attivita') }}">Attività</a></li>
                            <li><a href="{{ route('galleria') }}">Galleria</a></li>
                            <li><a href="{{ route('contatti') }}">Contatti</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="150">
                        <h6 class="footer-heading">Servizi</h6>
                        <ul class="footer-links">
                            <li><i class="bi bi-house-heart me-2"></i>Alloggi Rustici</li>
                            <li><i class="bi bi-cup-hot me-2"></i>Ristorante Tipico</li>
                            <li><i class="bi bi-tree me-2"></i>Trekking & Natura</li>
                            <li><i class="bi bi-bicycle me-2"></i>Mountain Bike</li>
                            <li><i class="bi bi-truck me-2"></i>Escursioni 4x4</li>
                            <li><i class="bi bi-stars me-2"></i>Eventi & Cerimonie</li>
                        </ul>
                    </div>
                    <div class="col-lg-3" data-aos="fade-up" data-aos-delay="200">
                        <h6 class="footer-heading">Contatti</h6>
                        <ul class="footer-contact-list">
                            <li>
                                <i class="bi bi-geo-alt"></i>
                                <span>Contrada Sciammo, SS.120 km 152<br>98033 Cesaro (ME), Sicilia</span>
                            </li>
                            <li>
                                <i class="bi bi-telephone"></i>
                                <a href="tel:+393208687666">320.86.87.666</a>
                            </li>
                            <li>
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:leanzaturismorurale@gmail.com">leanzaturismorurale@gmail.com</a>
                            </li>
                        </ul>
                        <a href="https://wa.me/393208687666?text=Salve!%20Vorrei%20informazioni%20sull%27agriturismo." target="_blank" rel="noopener" class="btn-whatsapp-footer mt-3">
                            <i class="bi bi-whatsapp me-2"></i>Scrivici su WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; {{ date('Y') }} Agriturismo Leanza La Baita. Tutti i diritti riservati.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                        <a href="#" class="footer-legal-link">Privacy Policy</a>
                        <span class="mx-2">·</span>
                        <a href="#" class="footer-legal-link">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- WhatsApp Floating Button --}}
    <a href="https://wa.me/393208687666?text=Salve!%20Vorrei%20informazioni%20sull%27agriturismo." target="_blank" rel="noopener" class="whatsapp-float" aria-label="Contattaci su WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="whatsapp-tooltip">Scrivici!</span>
    </a>

    {{-- Back to Top --}}
    <button id="backToTop" class="back-to-top" aria-label="Torna su">
        <i class="bi bi-arrow-up"></i>
    </button>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- AOS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    {{-- Custom JS --}}
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
