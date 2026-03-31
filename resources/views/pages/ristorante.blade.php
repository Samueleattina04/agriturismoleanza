@extends('layouts.app')

@section('content')

<section class="page-hero"
    style="background-image:url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1600&q=80');">
    <div class="container">
        <div class="hero-content text-center text-lg-start">
            <span class="section-script" style="color:var(--gold-light);">I sapori dei Nebrodi</span>
            <h1>Il Nostro Ristorante</h1>
            <p class="hero-subtitle">Cucina tradizionale siciliana con ingredienti del territorio, preparata con passione dalla nostra famiglia.</p>
            <div class="hero-breadcrumb">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
                <i class="bi bi-chevron-right" style="font-size:.75rem;"></i>
                <span>Ristorante</span>
            </div>
        </div>
    </div>
</section>

{{-- Intro --}}
<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-script">La nostra filosofia</span>
                <h2 class="section-title">Km Zero, Sapori<br>Centenari</h2>
                <div class="section-divider"></div>
                <p>La nostra cucina è un omaggio alla tradizione gastronomica siciliana e ai prodotti unici del territorio dei Nebrodi. Ogni piatto che portiamo in tavola nasce dal rispetto per la natura e per le antiche ricette tramandate di generazione in generazione.</p>
                <p>Il protagonista assoluto della nostra cucina è il <strong>Maiale Nero dei Nebrodi</strong>, una razza autoctona allevata allo stato brado nei nostri boschi. Dalla carne fresca agli insaccati, ogni prodotto è preparato direttamente da noi con cura artigianale.</p>
                <div class="d-flex gap-4 mt-4">
                    <div class="text-center">
                        <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);">100%</div>
                        <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;color:var(--text-light);">Km Zero</div>
                    </div>
                    <div style="width:1px;background:var(--cream-dark);"></div>
                    <div class="text-center">
                        <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);">4</div>
                        <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;color:var(--text-light);">Generazioni</div>
                    </div>
                    <div style="width:1px;background:var(--cream-dark);"></div>
                    <div class="text-center">
                        <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);">★5</div>
                        <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;color:var(--text-light);">Recensioni</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=800&q=80"
                         alt="Piatti tipici Nebrodi" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Menu --}}
<section class="section-py bg-cream">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">Le nostre specialità</span>
            <h2 class="section-title">I Piatti della Tradizione</h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h4 class="fw-bold mb-4" style="color:var(--green-dark);border-bottom:2px solid var(--gold);padding-bottom:.6rem;">
                    <i class="bi bi-fork-knife me-2 text-gold"></i>Antipasti e Salumi
                </h4>
                @foreach([
                    ['icon'=>'🥩','title'=>'Tagliere di Salumi Nebrodi','desc'=>'Soppressata, capicola, lonza e pancetta di maiale nero affumicati e stagionati secondo la tradizione.'],
                    ['icon'=>'🫒','title'=>'Olive Ammollicate della Nonna Pina','desc'=>'Le famose olive ammollicate secondo la ricetta segreta della Nonna Pina: una tradizione di famiglia che accompagna ogni antipasto.'],
                    ['icon'=>'🧀','title'=>'Formaggi Artigianali','desc'=>'Pecorino fresco e stagionato, ricotta di pecora, caciocavallo dei Nebrodi con miele di zagara.'],
                    ['icon'=>'🥗','title'=>'Verdure di Stagione','desc'=>'Friarielli, carciofi, funghi porcini e erbe selvatiche raccolte nei boschi, condite con olio extravergine locale.'],
                ] as $item)
                <div class="menu-item">
                    <div class="menu-item-icon">{{ $item['icon'] }}</div>
                    <div>
                        <div class="menu-item-title">{{ $item['title'] }}</div>
                        <p class="menu-item-desc">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach

                <h4 class="fw-bold mt-5 mb-4" style="color:var(--green-dark);border-bottom:2px solid var(--gold);padding-bottom:.6rem;">
                    <i class="bi bi-fork-knife me-2 text-gold"></i>Primi Piatti
                </h4>
                @foreach([
                    ['icon'=>'🍝','title'=>'Pasta al Ragù di Maiale Nero','desc'=>'Pasta artigianale condita con il nostro ragù lento di maiale nero dei Nebrodi, pomodoro locale e basilico fresco.'],
                    ['icon'=>'🫘','title'=>'Maccu di Fave','desc'=>'La zuppa tradizionale siciliana di fave secche con finocchietto selvatico, un piatto povero ma ricchissimo di sapore.'],
                    ['icon'=>'🍄','title'=>'Risotto ai Funghi Porcini','desc'=>'Funghi porcini freschi dei Nebrodi mantecati con formaggio locale e un filo di olio extravergine siciliano.'],
                ] as $item)
                <div class="menu-item">
                    <div class="menu-item-icon">{{ $item['icon'] }}</div>
                    <div>
                        <div class="menu-item-title">{{ $item['title'] }}</div>
                        <p class="menu-item-desc">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <h4 class="fw-bold mb-4" style="color:var(--green-dark);border-bottom:2px solid var(--gold);padding-bottom:.6rem;">
                    <i class="bi bi-fork-knife me-2 text-gold"></i>Secondi Piatti
                </h4>
                @foreach([
                    ['icon'=>'🔥','title'=>'Castrato alla Brace','desc'=>'Carne di castrato siciliano marinata con erbe aromatiche e cotta lentamente sulla brace di legno di quercia.'],
                    ['icon'=>'🐷','title'=>'Maialino allo Spiedo','desc'=>'Il tradizionale porceddu siciliano, preparato intero allo spiedo con il maiale nero dei Nebrodi.'],
                    ['icon'=>'🥩','title'=>'Bistecca di Maiale Nero','desc'=>'Taglio pregiato di maiale nero alla griglia con rosmarino, aglio e olio extravergine siciliano.'],
                ] as $item)
                <div class="menu-item">
                    <div class="menu-item-icon">{{ $item['icon'] }}</div>
                    <div>
                        <div class="menu-item-title">{{ $item['title'] }}</div>
                        <p class="menu-item-desc">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach

                <h4 class="fw-bold mt-5 mb-4" style="color:var(--green-dark);border-bottom:2px solid var(--gold);padding-bottom:.6rem;">
                    <i class="bi bi-fork-knife me-2 text-gold"></i>Dolci e Prodotti Tipici
                </h4>
                @foreach([
                    ['icon'=>'🍮','title'=>'Cannoli Siciliani','desc'=>'Cannoli con ricotta fresca di pecora, scorza d\'arancia candita e granella di pistacchio di Bronte.'],
                    ['icon'=>'🍯','title'=>'Miele dei Nebrodi','desc'=>'Miele artigianale di millefiori, zagara e melata, prodotto da apicoltori locali del Parco dei Nebrodi.'],
                    ['icon'=>'🫙','title'=>'Salsa Mariolo','desc'=>'Il nostro ragù artigianale di maiale nero da portare a casa. Il sapore dei Nebrodi nella tua cucina.'],
                ] as $item)
                <div class="menu-item">
                    <div class="menu-item-icon">{{ $item['icon'] }}</div>
                    <div>
                        <div class="menu-item-title">{{ $item['title'] }}</div>
                        <p class="menu-item-desc">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <p class="text-muted" style="font-size:.9rem;"><i class="bi bi-info-circle me-1"></i> Il menu varia in base alla stagione e ai prodotti disponibili. Siamo felici di soddisfare esigenze alimentari specifiche su prenotazione.</p>
            <a href="{{ route('contatti') }}" class="btn-primary-custom mt-3">
                <i class="bi bi-calendar-check"></i> Prenota un Tavolo
            </a>
        </div>
    </div>
</section>

{{-- Food images --}}
<section class="section-py">
    <div class="container">
        <div class="row g-3" data-aos="fade-up">
            @foreach([
                ['https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=600&q=80','Antipasti'],
                ['https://images.unsplash.com/photo-1476718406336-bb5a9690ee2a?w=600&q=80','Formaggi'],
                ['https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=600&q=80','Salumi'],
                ['https://images.unsplash.com/photo-1598908314732-07113901949e?w=600&q=80','Prodotti Tipici'],
            ] as $img)
            <div class="col-6 col-md-3">
                <div style="border-radius:var(--radius-md);overflow:hidden;height:220px;">
                    <img src="{{ $img[0] }}" alt="{{ $img[1] }} Nebrodi" style="width:100%;height:100%;object-fit:cover;" loading="lazy">
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <h2>Vivi l'Esperienza a Tavola</h2>
        <p>Prenota il tuo tavolo e lasciati conquistare dai sapori autentici dei Monti Nebrodi.</p>
        <a href="{{ route('contatti') }}" class="btn-gold">
            <i class="bi bi-calendar-check"></i> Prenota un Tavolo
        </a>
    </div>
</section>

@endsection
