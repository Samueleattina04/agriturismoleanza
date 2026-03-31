@extends('layouts.app')

@section('content')

<section class="page-hero"
    style="background-image:url('https://images.unsplash.com/photo-1551632811-561732d1e306?w=1600&q=80');">
    <div class="container">
        <div class="hero-content text-center text-lg-start">
            <span class="section-script" style="color:var(--gold-light);">Adrenalina e natura</span>
            <h1>Le Nostre Attività</h1>
            <p class="hero-subtitle">Trekking, mountain bike, escursioni e molto altro tra i paesaggi mozzafiato dei Monti Nebrodi.</p>
            <div class="hero-breadcrumb">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
                <i class="bi bi-chevron-right" style="font-size:.75rem;"></i>
                <span>Attività</span>
            </div>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">Cosa fare da noi</span>
            <h2 class="section-title">Esplora i Monti Nebrodi</h2>
            <div class="section-divider center"></div>
            <p class="mx-auto" style="max-width:600px;">I Monti Nebrodi offrono un patrimonio naturale straordinario. La nostra struttura è la base ideale per esplorarlo in totale sicurezza, con guide esperte del territorio.</p>
        </div>

        <div class="row g-4">
            @foreach([
                [
                    'img'   => 'https://images.unsplash.com/photo-1551632811-561732d1e306?w=800&q=80',
                    'title' => 'Trekking Guidato',
                    'badge' => 'Natura',
                    'badge_icon' => 'bi-tree',
                    'desc'  => 'Percorsi guidati attraverso i boschi di faggio e quercia del Parco dei Nebrodi. Adatti a tutti i livelli, dai sentieri facili per famiglie ai percorsi impegnativi per escursionisti esperti.',
                    'details' => ['Durata: 2-6 ore','Livelli: Facile/Medio/Difficile','Include: guida esperta, mappa, acqua'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=800&q=80',
                    'title' => 'Mountain Bike',
                    'badge' => 'Sport',
                    'badge_icon' => 'bi-bicycle',
                    'desc'  => 'Percorsi in mountain bike tra i sentieri dei Nebrodi, adatti a diversi livelli di preparazione fisica. Possibilità di noleggio bici su richiesta e accompagnamento con guida locale.',
                    'details' => ['Durata: 3-5 ore','Livelli: Medio/Avanzato','Include: guida, casco, acqua'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1462275646964-a0e3386b89fa?w=800&q=80',
                    'title' => 'Escursioni 4x4',
                    'badge' => 'Avventura',
                    'badge_icon' => 'bi-truck',
                    'desc'  => 'Esplora i luoghi più inaccessibili dei Nebrodi a bordo di fuoristrada guidati da esperti locali. Un\'avventura unica per raggiungere punti panoramici altrimenti irraggiungibili.',
                    'details' => ['Durata: 4-8 ore','Gruppi: 4-8 persone','Include: veicolo, guida, pranzo al sacco'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
                    'title' => 'Birdwatching',
                    'badge' => 'Natura',
                    'badge_icon' => 'bi-binoculars',
                    'desc'  => 'I Nebrodi ospitano una straordinaria biodiversità aviaria. Con la guida ornitologica, potrai avvistare aquile reali, avvoltoi grifoni e molte altre specie rare.',
                    'details' => ['Durata: 3-4 ore mattutine','Livelli: Tutti','Include: binocoli, guida ornitologica'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1505765050516-f72dcac9c60e?w=800&q=80',
                    'title' => 'Fotografia Naturalistica',
                    'badge' => 'Cultura',
                    'badge_icon' => 'bi-camera',
                    'desc'  => 'I paesaggi dei Nebrodi sono uno spettacolo per gli occhi e per l\'obiettivo. Workshop fotografici guidati da fotografi professionisti per immortalare la bellezza selvaggia di questo territorio.',
                    'details' => ['Durata: Full day','Livelli: Tutti','Include: guida fotografa, stampa foto'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&q=80',
                    'title' => 'Eventi & Cerimonie',
                    'badge' => 'Celebrazioni',
                    'badge_icon' => 'bi-stars',
                    'desc'  => 'Organizziamo eventi privati, matrimoni rurali, feste aziendali e celebrazioni speciali in un contesto unico. Spazi all\'aperto e al coperto, cucina personalizzata e un\'atmosfera indimenticabile.',
                    'details' => ['Capacità: fino a 100 persone','Servizi: catering, decorazioni','Personalizzabile'],
                ],
            ] as $i => $act)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                <div class="activity-card">
                    <img src="{{ $act['img'] }}" alt="{{ $act['title'] }} Nebrodi" loading="lazy">
                    <div class="activity-card-overlay">
                        <div class="activity-badge">
                            <i class="bi {{ $act['badge_icon'] }}"></i> {{ $act['badge'] }}
                        </div>
                        <h4>{{ $act['title'] }}</h4>
                        <p>{{ $act['desc'] }}</p>
                    </div>
                </div>
                <div class="p-3 bg-white rounded-bottom shadow-sm">
                    <ul class="list-unstyled mb-2" style="display:flex;flex-direction:column;gap:.3rem;">
                        @foreach($act['details'] as $d)
                        <li style="font-size:.82rem;color:var(--text-mid);">
                            <i class="bi bi-check2 text-gold me-1"></i>{{ $d }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contatti') }}" class="btn-primary-custom w-100 justify-content-center mt-2" style="font-size:.8rem;padding:.5rem 1rem;">
                        <i class="bi bi-info-circle"></i> Richiedi Info
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Territory info --}}
<section class="section-py bg-cream">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80"
                         alt="Parco dei Nebrodi" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-script">Il nostro territorio</span>
                <h2 class="section-title">Il Parco dei Nebrodi</h2>
                <div class="section-divider"></div>
                <p>Il <strong>Parco Regionale dei Nebrodi</strong> è la più grande area naturale protetta della Sicilia: oltre 85.000 ettari di boschi, pascoli, laghi e torrenti che ospitano una biodiversità straordinaria.</p>
                <p>Siamo posizionati esattamente nel cuore del parco, sulla <em>Via dei Parchi</em> che collega quattro aree naturali protette. Da qui puoi raggiungere facilmente i laghi di Biviere e Ancipa, il Piano Zucchi e le vette più alte dei Nebrodi.</p>
                <div class="row g-3 mt-2">
                    @foreach(['85.000 ha di Parco Protetto','Oltre 50 specie animali rare','Laghi cristallini','Foreste di faggio millenarie'] as $fact)
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold"></i>
                            <span style="font-size:.88rem;font-weight:700;">{{ $fact }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <h2>Sei Pronto per l'Avventura?</h2>
        <p>Contattaci per pianificare le tue attività e rendere il tuo soggiorno indimenticabile.</p>
        <a href="{{ route('contatti') }}" class="btn-gold">
            <i class="bi bi-calendar-check"></i> Organizza la tua Visita
        </a>
    </div>
</section>

@endsection
