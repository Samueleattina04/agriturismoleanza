@extends('layouts.app')

@section('content')

<section class="page-hero"
    style="background-image:url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=1600&q=80');">
    <div class="container">
        <div class="hero-content text-center text-lg-start">
            <span class="section-script" style="color:var(--gold-light);">Riposo e benessere</span>
            <h1>I Nostri Alloggi</h1>
            <p class="hero-subtitle">Camere confortevoli in stile rustico, immerse nel silenzio e nella bellezza dei boschi dei Nebrodi.</p>
            <div class="hero-breadcrumb">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
                <i class="bi bi-chevron-right" style="font-size:.75rem;"></i>
                <span>Alloggi</span>
            </div>
        </div>
    </div>
</section>

{{-- Intro --}}
<section class="section-py">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <span class="section-script">La tua casa tra i boschi</span>
                <h2 class="section-title">Soggiorna nella Baita più Alta della Sicilia</h2>
                <div class="section-divider center"></div>
                <p>7 chalets indipendenti immersi nel bosco dei Nebrodi a 1000 metri di altitudine. Ogni baita è di <strong>32 mq</strong>, ospita fino a <strong>4 persone</strong>, con letto matrimoniale, zona letti bambini, bagno con doccia, aria condizionata, riscaldamento, TV LCD, Wi-Fi, terrazzo con panchina e <strong>vista montagna</strong>.</p>
            </div>
        </div>
    </div>
</section>

{{-- Rooms --}}
<section class="section-py bg-cream">
    <div class="container">
        {{-- 7 chalets highlight --}}
        <div class="row g-3 mb-5 text-center">
            @foreach([
                ['bi-house-heart','7','Baite Indipendenti'],
                ['bi-rulers','32 m²','Ogni Chalet'],
                ['bi-people','4','Persone Max'],
                ['bi-eye','Vista','Montagna'],
            ] as $s)
            <div class="col-6 col-md-3" data-aos="fade-up">
                <div class="p-3 bg-white rounded-4 shadow-sm">
                    <i class="bi {{ $s[0] }}" style="font-size:1.8rem;color:var(--gold);display:block;margin-bottom:.4rem;"></i>
                    <div style="font-family:var(--font-serif);font-size:1.8rem;font-weight:700;color:var(--green-dark);line-height:1;">{{ $s[1] }}</div>
                    <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light);margin-top:.2rem;">{{ $s[2] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row g-5">
            @foreach([
                [
                    'img'   => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=900&q=80',
                    'name'  => 'Baita Standard (1-4)',
                    'desc'  => 'Chalet indipendente di 32 mq con letto matrimoniale e zona letti bambini. Ampio bagno con box doccia (80×120 cm) e asciugacapelli. Terrazzo con panchina e vista panoramica sulla montagna. Tariffe mezza pensione o pensione completa.',
                    'size'  => '32 m²',
                    'capacity' => 'fino a 4 persone',
                    'amenities' => ['bi-wifi','bi-thermometer-half','bi-wind','bi-tv','bi-droplet','bi-tree'],
                    'amenity_labels' => ['Wi-Fi','Riscaldamento','Aria Condizionata','TV LCD','Bagno Privato','Vista Montagna'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1560185007-c5ca9d2c014d?w=900&q=80',
                    'name'  => 'Baita Famiglia (5-6)',
                    'desc'  => 'Ideale per famiglie con bambini: chalet di 32 mq con configurazione flessibile, terrazzo privato e connessione Wi-Fi esterna. Struttura comunicante disponibile su richiesta per gruppi o famiglie numerose.',
                    'size'  => '32 m²',
                    'capacity' => 'fino a 4 persone',
                    'amenities' => ['bi-wifi','bi-thermometer-half','bi-wind','bi-tv','bi-droplet','bi-people'],
                    'amenity_labels' => ['Wi-Fi','Riscaldamento','Aria Condizionata','TV LCD','Bagno Privato','Camere Comunicanti'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900&q=80',
                    'name'  => 'Baita Premium (7)',
                    'desc'  => 'La baita più esclusiva della struttura, con posizione privilegiata e ampio terrazzo panoramico. Stessa metratura e dotazioni delle altre baite, con una vista mozzafiato sui boschi e le vette dei Nebrodi.',
                    'size'  => '32 m²',
                    'capacity' => 'fino a 4 persone',
                    'amenities' => ['bi-wifi','bi-thermometer-half','bi-wind','bi-tv','bi-droplet','bi-stars'],
                    'amenity_labels' => ['Wi-Fi','Riscaldamento','Aria Condizionata','TV LCD','Bagno Privato','Vista Premium'],
                ],
            ] as $i => $room)
            <div class="col-12" data-aos="{{ $i % 2 === 0 ? 'fade-right' : 'fade-left' }}">
                <div class="room-card">
                    <div class="row g-0 {{ $i % 2 !== 0 ? 'flex-row-reverse' : '' }}">
                        <div class="col-lg-6">
                            <img src="{{ $room['img'] }}" alt="{{ $room['name'] }}" class="room-card-img w-100 h-100" style="min-height:300px;object-fit:cover;" loading="lazy">
                        </div>
                        <div class="col-lg-6 d-flex align-items-center">
                            <div class="room-card-body p-4 p-lg-5">
                                <h3>{{ $room['name'] }}</h3>
                                <div class="d-flex gap-3 mb-3">
                                    <span class="room-amenity"><i class="bi bi-rulers"></i> {{ $room['size'] }}</span>
                                    <span class="room-amenity"><i class="bi bi-people"></i> {{ $room['capacity'] }}</span>
                                </div>
                                <p>{{ $room['desc'] }}</p>
                                <div class="room-amenities">
                                    @foreach($room['amenities'] as $k => $icon)
                                    <span class="room-amenity">
                                        <i class="bi {{ $icon }}"></i>
                                        {{ $room['amenity_labels'][$k] }}
                                    </span>
                                    @endforeach
                                </div>
                                <a href="{{ route('contatti') }}" class="btn-gold mt-3">
                                    <i class="bi bi-calendar-check"></i> Prenota questa Camera
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Inclusions --}}
<section class="section-py">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">Nel prezzo è incluso</span>
            <h2 class="section-title">Cosa è Incluso nel Soggiorno</h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach([
                ['icon'=>'bi-cup-hot','title'=>'Colazione Inclusa','desc'=>'Ogni mattina una ricca colazione con prodotti tipici del territorio.'],
                ['icon'=>'bi-wifi','title'=>'Wi-Fi Gratuito','desc'=>'Connessione internet in tutta la struttura per rimanere connessi.'],
                ['icon'=>'bi-geo-alt','title'=>'Parcheggio Privato','desc'=>'Ampio parcheggio privato e sicuro per auto e moto.'],
                ['icon'=>'bi-map','title'=>'Mappe Sentieri','desc'=>'Mappe dettagliate dei sentieri e percorsi locali a disposizione.'],
                ['icon'=>'bi-info-circle','title'=>'Consulenza Locale','desc'=>'Consigli personalizzati su cosa visitare e dove mangiare.'],
                ['icon'=>'bi-telephone','title'=>'Assistenza H24','desc'=>'Sempre a disposizione per qualsiasi necessità durante il soggiorno.'],
            ] as $item)
            <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                <div class="text-center p-3">
                    <i class="bi {{ $item['icon'] }}" style="font-size:2rem;color:var(--gold);display:block;margin-bottom:.6rem;"></i>
                    <strong style="font-size:.88rem;color:var(--green-dark);">{{ $item['title'] }}</strong>
                    <p style="font-size:.8rem;margin-top:.3rem;">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <h2>Pronto a Prenotare?</h2>
        <p>Contattaci per disponibilità e tariffe. Risponderemo nel più breve tempo possibile.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('contatti') }}" class="btn-gold">
                <i class="bi bi-envelope"></i> Richiedi Disponibilità
            </a>
            <a href="https://wa.me/393208687666?text=Salve!%20Vorrei%20informazioni%20sugli%20alloggi." target="_blank" rel="noopener" class="btn-outline-light-custom">
                <i class="bi bi-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
