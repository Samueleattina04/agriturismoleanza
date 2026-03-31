@extends('layouts.app')

@section('content')

<section class="page-hero"
    style="background-image:url('https://images.unsplash.com/photo-1502782823781-b0c5f4a600e9?w=1600&q=80');">
    <div class="container">
        <div class="hero-content text-center text-lg-start">
            <span class="section-script" style="color:var(--gold-light);">Le nostre immagini</span>
            <h1>Galleria Fotografica</h1>
            <p class="hero-subtitle">Un viaggio visivo tra i paesaggi, i sapori e l'ospitalità dell'Agriturismo Leanza La Baita.</p>
            <div class="hero-breadcrumb">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
                <i class="bi bi-chevron-right" style="font-size:.75rem;"></i>
                <span>Galleria</span>
            </div>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        {{-- Filter buttons --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up">
            <button class="gallery-filter-btn active" data-filter="all">Tutte le Foto</button>
            <button class="gallery-filter-btn" data-filter="natura">Natura</button>
            <button class="gallery-filter-btn" data-filter="cucina">Cucina</button>
            <button class="gallery-filter-btn" data-filter="alloggi">Alloggi</button>
            <button class="gallery-filter-btn" data-filter="attivita">Attività</button>
        </div>

        {{-- Masonry gallery --}}
        <div class="gallery-masonry" id="galleryGrid" data-aos="fade-up">

            @php
            $photos = [
                ['url'=>'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80','cat'=>'natura','alt'=>'Panorama Monti Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80','cat'=>'cucina','alt'=>'Cucina tipica siciliana'],
                ['url'=>'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=700&q=80','cat'=>'alloggi','alt'=>'Camera agriturismo'],
                ['url'=>'https://images.unsplash.com/photo-1551632811-561732d1e306?w=700&q=80','cat'=>'attivita','alt'=>'Trekking Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=700&q=80','cat'=>'natura','alt'=>'Paesaggio montano Sicilia'],
                ['url'=>'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600&q=80','cat'=>'cucina','alt'=>'Piatti tradizionali Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=700&q=80','cat'=>'attivita','alt'=>'Mountain bike Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=700&q=80','cat'=>'alloggi','alt'=>'Suite La Baita'],
                ['url'=>'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80','cat'=>'natura','alt'=>'Boschi Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1598908314732-07113901949e?w=600&q=80','cat'=>'cucina','alt'=>'Prodotti tipici locali'],
                ['url'=>'https://images.unsplash.com/photo-1462275646964-a0e3386b89fa?w=700&q=80','cat'=>'attivita','alt'=>'Escursione 4x4 Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1502784444187-359ac186c5bb?w=700&q=80','cat'=>'natura','alt'=>'Tramonto Sicilia'],
                ['url'=>'https://images.unsplash.com/photo-1560185007-c5ca9d2c014d?w=700&q=80','cat'=>'alloggi','alt'=>'Camera vista bosco'],
                ['url'=>'https://images.unsplash.com/photo-1476718406336-bb5a9690ee2a?w=600&q=80','cat'=>'cucina','alt'=>'Formaggi Nebrodi'],
                ['url'=>'https://images.unsplash.com/photo-1505765050516-f72dcac9c60e?w=700&q=80','cat'=>'attivita','alt'=>'Fotografia naturalistica'],
                ['url'=>'https://images.unsplash.com/photo-1573490526890-e4e2fba88e2a?w=700&q=80','cat'=>'alloggi','alt'=>'Dettaglio camera rustica'],
                ['url'=>'https://images.unsplash.com/photo-1511578314322-379afb476865?w=700&q=80','cat'=>'attivita','alt'=>'Evento speciale Agriturismo'],
                ['url'=>'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=600&q=80','cat'=>'cucina','alt'=>'Antipasti siciliani'],
            ];
            @endphp

            @foreach($photos as $photo)
            <div class="gallery-masonry-item" data-category="{{ $photo['cat'] }}">
                <img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" loading="lazy">
                <div class="gallery-masonry-overlay" data-lightbox="{{ $photo['url'] }}">
                    <i class="bi bi-zoom-in"></i>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <h2>Vuoi Visitarci?</h2>
        <p>Le foto non rendono giustizia alla bellezza del posto. Vieni a scoprirlo di persona!</p>
        <a href="{{ route('contatti') }}" class="btn-gold">
            <i class="bi bi-calendar-check"></i> Prenota il tuo Soggiorno
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Gallery filter
document.querySelectorAll('.gallery-filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.gallery-filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('.gallery-masonry-item').forEach(item => {
            const show = filter === 'all' || item.dataset.category === filter;
            item.style.display = show ? 'block' : 'none';
        });
    });
});

// Lightbox triggers on overlay
document.querySelectorAll('.gallery-masonry-overlay').forEach(overlay => {
    overlay.addEventListener('click', function (e) {
        e.stopPropagation();
    });
});
</script>
@endpush
