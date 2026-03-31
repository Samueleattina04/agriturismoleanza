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
                <p>Le nostre camere sono pensate per offrire tutto il comfort senza rinunciare all'autenticità. Arredi in legno, materiali naturali e la vista sui boschi dei Nebrodi creano un'atmosfera unica, perfetta per ricaricarsi in totale relax.</p>
            </div>
        </div>
    </div>
</section>

{{-- Rooms --}}
<section class="section-py bg-cream">
    <div class="container">
        <div class="row g-5">
            @foreach([
                [
                    'img'   => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=900&q=80',
                    'name'  => 'Camera Bosco',
                    'desc'  => 'La nostra camera più panoramica, con finestre affacciate direttamente sul bosco di querce. Perfetta per una coppia che vuole immergersi nella natura. Arredata con legni antichi e tessuti naturali.',
                    'size'  => '22 m²',
                    'capacity' => '2 persone',
                    'amenities' => ['bi-wifi','bi-thermometer-half','bi-tv','bi-droplet','bi-tree'],
                    'amenity_labels' => ['Wi-Fi','Riscaldamento','TV','Bagno Privato','Vista Bosco'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1560185007-c5ca9d2c014d?w=900&q=80',
                    'name'  => 'Camera Famiglia',
                    'desc'  => 'Spaziosa e accogliente, la camera Famiglia è pensata per chi viaggia con bambini. Due letti singoli e un matrimoniale, con tutti i comfort necessari e spazio per giocare.',
                    'size'  => '35 m²',
                    'capacity' => '4 persone',
                    'amenities' => ['bi-wifi','bi-thermometer-half','bi-tv','bi-droplet','bi-people'],
                    'amenity_labels' => ['Wi-Fi','Riscaldamento','TV','Bagno Privato','Familiare'],
                ],
                [
                    'img'   => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900&q=80',
                    'name'  => 'Suite La Baita',
                    'desc'  => 'La nostra suite più esclusiva: un soggiorno con camino, camera da letto separata e ampio bagno con doccia vista bosco. Il massimo del comfort in stile montano siciliano.',
                    'size'  => '50 m²',
                    'capacity' => '2 persone',
                    'amenities' => ['bi-wifi','bi-fire','bi-tv','bi-droplet','bi-stars'],
                    'amenity_labels' => ['Wi-Fi','Camino','TV','Bagno Privato','Premium'],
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
