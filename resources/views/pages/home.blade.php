@extends('layouts.app')

@section('content')

{{-- ============================================================ HERO ---- --}}
<section class="home-hero">
    <div class="container">
        <div class="hero-content text-center text-lg-start" style="max-width:700px;">
            <div class="hero-badge" data-aos="fade-down">
                <i class="bi bi-geo-alt-fill"></i> Monti Nebrodi, Sicilia · 1000m s.l.m.
            </div>
            <span class="hero-script" data-aos="fade-up" data-aos-delay="100">Benvenuti all'</span>
            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="150">
                Agriturismo<br>Leanza La Baita
            </h1>
            <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="220">
                Dove Natura e Sapori Diventano Vacanza.<br>
                La baita più alta della Sicilia tra i boschi incontaminati dei Nebrodi.
            </p>
            <div class="d-flex flex-wrap gap-3" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('contatti') }}" class="btn-gold">
                    <i class="bi bi-calendar-check"></i> Prenota il tuo Soggiorno
                </a>
                <a href="{{ route('chi-siamo') }}" class="btn-outline-light-custom">
                    <i class="bi bi-arrow-right-circle"></i> Scopri di più
                </a>
            </div>
        </div>
    </div>

    {{-- Stats bar --}}
    <div class="hero-stats d-none d-lg-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-auto">
                    <div class="hero-stat-item">
                        <div class="stat-number count-up" data-target="1000" data-suffix="m">0m</div>
                        <div class="stat-label">Quota s.l.m.</div>
                    </div>
                </div>
                <div class="col-auto d-flex align-items-center">
                    <div class="hero-stat-divider"></div>
                </div>
                <div class="col-auto">
                    <div class="hero-stat-item">
                        <div class="stat-number">4</div>
                        <div class="stat-label">Parchi Naturali Vicini</div>
                    </div>
                </div>
                <div class="col-auto d-flex align-items-center">
                    <div class="hero-stat-divider"></div>
                </div>
                <div class="col-auto">
                    <div class="hero-stat-item">
                        <div class="stat-number count-up" data-target="100" data-suffix="%">0%</div>
                        <div class="stat-label">Prodotti a Km 0</div>
                    </div>
                </div>
                <div class="col-auto d-flex align-items-center">
                    <div class="hero-stat-divider"></div>
                </div>
                <div class="col-auto">
                    <div class="hero-stat-item">
                        <div class="stat-number">★ 5.0</div>
                        <div class="stat-label">Rating Ospiti</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-scroll-indicator d-none d-md-flex">
        <span>Scorri</span>
        <i class="bi bi-chevron-down"></i>
    </div>
</section>

{{-- ============================================================ STRIP ---- --}}
<div class="about-strip">
    <div class="about-strip-inner">
        @foreach(array_merge([
            ['icon'=>'bi-tree','text'=>'Monti Nebrodi'],
            ['icon'=>'bi-house-heart','text'=>'Alloggi Rustici'],
            ['icon'=>'bi-cup-hot','text'=>'Cucina Tipica Siciliana'],
            ['icon'=>'bi-bicycle','text'=>'Mountain Bike'],
            ['icon'=>'bi-stars','text'=>'Prodotti a Km 0'],
            ['icon'=>'bi-geo-alt','text'=>'Via dei Parchi'],
            ['icon'=>'bi-moon-stars','text'=>'Notti Stellate'],
            ['icon'=>'bi-tree','text'=>'Monti Nebrodi'],
            ['icon'=>'bi-house-heart','text'=>'Alloggi Rustici'],
            ['icon'=>'bi-cup-hot','text'=>'Cucina Tipica Siciliana'],
            ['icon'=>'bi-bicycle','text'=>'Mountain Bike'],
            ['icon'=>'bi-stars','text'=>'Prodotti a Km 0'],
            ['icon'=>'bi-geo-alt','text'=>'Via dei Parchi'],
            ['icon'=>'bi-moon-stars','text'=>'Notti Stellate'],
        ], []) as $item)
        <div class="about-strip-item">
            <i class="bi {{ $item['icon'] }}"></i>
            {{ $item['text'] }}
        </div>
        <span style="color:rgba(200,149,42,.4);font-size:1.2rem;">◆</span>
        @endforeach
    </div>
</div>

{{-- ============================================================ ABOUT ---- --}}
<section class="section-py" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80"
                         alt="Paesaggio Monti Nebrodi dall'Agriturismo Leanza La Baita"
                         loading="lazy">
                    <div class="about-badge-overlay">
                        <div class="badge-number">1000</div>
                        <div class="badge-text">metri di<br>altitudine</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                <span class="section-script">La nostra storia</span>
                <h2 class="section-title">La Baita più Alta<br>della Sicilia</h2>
                <div class="section-divider"></div>
                <p>Immersa tra i boschi dei <strong>Monti Nebrodi</strong>, sulla <em>Via dei Parchi</em> che collega Alcantara, Etna, Nebrodi e Madonie, l'Agriturismo Leanza La Baita è molto più di un posto dove dormire: è un'esperienza autentica a contatto con la natura incontaminata della Sicilia.</p>
                <p>A 1000 metri di altitudine, tra Cesaro e Troina, la nostra famiglia vi accoglie con calore e tradizione, offrendovi i sapori genuini del territorio: il maiale nero dei Nebrodi, il castrato, i formaggi artigianali e le conserve preparate secondo le ricette di un tempo.</p>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                            <span class="fw-bold" style="font-size:.9rem;">Gestione familiare</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                            <span class="fw-bold" style="font-size:.9rem;">Prodotti a km 0</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                            <span class="fw-bold" style="font-size:.9rem;">Natura incontaminata</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                            <span class="fw-bold" style="font-size:.9rem;">Cucina tradizionale</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('chi-siamo') }}" class="btn-primary-custom mt-4">
                    <i class="bi bi-arrow-right-circle"></i> Scopri la nostra storia
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ SERVICES ---- --}}
<section class="section-py bg-cream" id="services">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">Cosa offriamo</span>
            <h2 class="section-title">I Nostri Servizi</h2>
            <div class="section-divider center"></div>
            <p class="mx-auto" style="max-width:550px;">Ogni dettaglio è pensato per regalarti un'esperienza indimenticabile tra i Monti Nebrodi.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="50">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600&q=80"
                         alt="Alloggi Agriturismo Leanza" class="service-card-img" loading="lazy">
                    <div class="service-card-body">
                        <div class="service-icon"><i class="bi bi-house-heart"></i></div>
                        <h4>Alloggi</h4>
                        <p>Camere accoglienti in stile rustico, con tutto il comfort per un riposo rigenerante tra i boschi.</p>
                        <a href="{{ route('alloggi') }}" class="read-more">Scopri <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80"
                         alt="Ristorante tipico Nebrodi" class="service-card-img" loading="lazy">
                    <div class="service-card-body">
                        <div class="service-icon"><i class="bi bi-cup-hot"></i></div>
                        <h4>Ristorante</h4>
                        <p>Cucina tradizionale siciliana con i prodotti del nostro allevamento. Sapori autentici a km zero.</p>
                        <a href="{{ route('ristorante') }}" class="read-more">Scopri <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?w=600&q=80"
                         alt="Trekking Monti Nebrodi" class="service-card-img" loading="lazy">
                    <div class="service-card-body">
                        <div class="service-icon"><i class="bi bi-tree"></i></div>
                        <h4>Attività Outdoor</h4>
                        <p>Trekking, mountain bike ed escursioni 4x4 guidate tra i paesaggi mozzafiato del Parco dei Nebrodi.</p>
                        <a href="{{ route('attivita') }}" class="read-more">Scopri <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&q=80"
                         alt="Eventi e cerimonie Nebrodi" class="service-card-img" loading="lazy">
                    <div class="service-card-body">
                        <div class="service-icon"><i class="bi bi-stars"></i></div>
                        <h4>Eventi & Cerimonie</h4>
                        <p>Il luogo perfetto per cerimonie, feste aziendali e celebrazioni speciali in un contesto unico.</p>
                        <a href="{{ route('contatti') }}" class="read-more">Scopri <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ FOOD ---- --}}
<section class="section-py food-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-script">I sapori del territorio</span>
                <h2 class="section-title">Cucina Tipica<br>dei Nebrodi</h2>
                <div class="section-divider"></div>
                <p>Il nostro ristorante celebra la ricchezza gastronomica dei Monti Nebrodi. Ogni piatto racconta la storia di un territorio unico, con ingredienti genuini provenienti dal nostro allevamento e dalle produzioni locali.</p>
                <p>Assapora il <strong>Maiale Nero dei Nebrodi</strong>, i formaggi artigianali, il castrato alla brace e le conserve preparate secondo le antiche ricette di famiglia. Un viaggio di sapori che non dimenticherai.</p>
                <a href="{{ route('ristorante') }}" class="btn-primary-custom mt-2">
                    <i class="bi bi-book-half"></i> Scopri il Menu
                </a>
            </div>
            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
                <div class="row g-3">
                    @foreach([
                        ['icon'=>'🐷','title'=>'Maiale Nero dei Nebrodi','desc'=>'Allevato allo stato brado, protagonista dei nostri salumi e delle nostre pietanze tipiche.'],
                        ['icon'=>'🐑','title'=>'Castrato Siciliano','desc'=>'Carne pregiata della tradizione pastorale siciliana, preparata alla brace con erbe aromatiche.'],
                        ['icon'=>'🧀','title'=>'Formaggi Artigianali','desc'=>'Pecorino, ricotta e caciocavallo prodotti localmente secondo le antiche tecniche casearie.'],
                        ['icon'=>'🥫','title'=>'Salse "Mariolo"','desc'=>'Il nostro ragù artigianale di maiale nero, un\'eccellenza gastronomica da portare a casa.'],
                        ['icon'=>'🍄','title'=>'Funghi & Erbe Selvatiche','desc'=>'Raccogliere nei boschi dei Nebrodi i migliori funghi e erbe aromatiche di stagione.'],
                        ['icon'=>'🍷','title'=>'Vini Locali','desc'=>'Selezione di vini siciliani DOC per accompagnare ogni pietanza della tradizione isolana.'],
                    ] as $item)
                    <div class="col-md-4 col-6">
                        <div class="food-card">
                            <span class="food-icon">{{ $item['icon'] }}</span>
                            <h5>{{ $item['title'] }}</h5>
                            <p>{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ GALLERY PREVIEW ---- --}}
<section class="section-py">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">Le nostre immagini</span>
            <h2 class="section-title">Un Luogo da Vivere</h2>
            <div class="section-divider center"></div>
        </div>
        <div class="gallery-grid" data-aos="fade-up" data-aos-delay="100">
            <div class="gallery-item gallery-item-1">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=900&q=80"
                     alt="Panorama Monti Nebrodi" loading="lazy">
                <div class="gallery-item-overlay"><span>Panorami Nebrodi</span></div>
            </div>
            <div class="gallery-item gallery-item-2">
                <img src="https://images.unsplash.com/photo-1573490526890-e4e2fba88e2a?w=600&q=80"
                     alt="Camera agriturismo" loading="lazy">
                <div class="gallery-item-overlay"><span>Le Nostre Camere</span></div>
            </div>
            <div class="gallery-item gallery-item-3">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80"
                     alt="Cucina tipica siciliana" loading="lazy">
                <div class="gallery-item-overlay"><span>Cucina Tipica</span></div>
            </div>
            <div class="gallery-item gallery-item-4">
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=700&q=80"
                     alt="Trekking montagna Sicilia" loading="lazy">
                <div class="gallery-item-overlay"><span>Trekking</span></div>
            </div>
            <div class="gallery-item gallery-item-5">
                <img src="https://images.unsplash.com/photo-1598908314732-07113901949e?w=700&q=80"
                     alt="Prodotti tipici Nebrodi" loading="lazy">
                <div class="gallery-item-overlay"><span>Prodotti Tipici</span></div>
            </div>
            <div class="gallery-item gallery-item-6">
                <img src="https://images.unsplash.com/photo-1502784444187-359ac186c5bb?w=600&q=80"
                     alt="Tramonto Sicilia" loading="lazy">
                <div class="gallery-item-overlay"><span>Tramonti</span></div>
            </div>
        </div>
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="{{ route('galleria') }}" class="btn-primary-custom">
                <i class="bi bi-images"></i> Vedi Tutta la Galleria
            </a>
        </div>
    </div>
</section>

{{-- ============================================================ CTA ---- --}}
<section class="cta-banner" data-aos="fade-up">
    <div class="container">
        <span class="section-script" style="color:var(--gold-light);font-size:1.6rem;">Sei pronto?</span>
        <h2>Vivi l'Esperienza Leanza</h2>
        <p>Prenota il tuo soggiorno nell'agriturismo più alto della Sicilia e lasciati travolgere dalla magia dei Monti Nebrodi.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('contatti') }}" class="btn-gold">
                <i class="bi bi-calendar-check"></i> Prenota Ora
            </a>
            <a href="tel:+393208687666" class="btn-outline-light-custom">
                <i class="bi bi-telephone"></i> 320 86 87 666
            </a>
        </div>
    </div>
</section>

{{-- ============================================================ TESTIMONIALS ---- --}}
<section class="section-py bg-cream">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">Cosa dicono di noi</span>
            <h2 class="section-title">Le Recensioni dei Nostri Ospiti</h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            @foreach([
                ['name'=>'Marco R.','location'=>'Milano','initial'=>'M','text'=>'Un posto magico! Siamo tornati per la terza volta e ogni volta è come la prima. La cucina è straordinaria, specialmente il maiale nero. Consigliato a tutti!'],
                ['name'=>'Sofia M.','location'=>'Roma','initial'=>'S','text'=>'Esperienza indimenticabile tra natura e sapori autentici. Il trekking guidato è stato fantastico e la famiglia Leanza ci ha accolto come a casa. Torneremo presto!'],
                ['name'=>'Giovanni B.','location'=>'Catania','initial'=>'G','text'=>'Paesaggi mozzafiato e cucina genuina. I formaggi e i salumi di maiale nero sono eccezionali. Il posto perfetto per staccare dalla città e ricaricare le energie.'],
            ] as $t)
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="testimonial-text">"{{ $t['text'] }}"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">{{ $t['initial'] }}</div>
                        <div>
                            <div class="testimonial-name">{{ $t['name'] }}</div>
                            <div class="testimonial-location"><i class="bi bi-geo-alt me-1"></i>{{ $t['location'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================ MAP ---- --}}
<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-script">Come raggiungerci</span>
                <h2 class="section-title">Dove Siamo</h2>
                <div class="section-divider"></div>
                <ul class="list-unstyled mt-3" style="display:flex;flex-direction:column;gap:.9rem;">
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-geo-alt-fill text-gold fs-5 mt-1"></i>
                        <div>
                            <strong>Indirizzo</strong><br>
                            <span class="text-muted">Contrada Sciammo, SS.120 km 152<br>Tra Cesaro e Troina (ME), Sicilia</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-signpost-2-fill text-gold fs-5 mt-1"></i>
                        <div>
                            <strong>Sulla Via dei Parchi</strong><br>
                            <span class="text-muted">Alcantara · Etna · Nebrodi · Madonie</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-telephone-fill text-gold fs-5 mt-1"></i>
                        <div>
                            <strong>Per informazioni</strong><br>
                            <a href="tel:+393208687666" class="fw-bold">320 86 87 666</a>
                        </div>
                    </li>
                </ul>
                <a href="https://wa.me/393208687666?text=Salve!%20Vorrei%20informazioni%20per%20raggiungervi." target="_blank" rel="noopener" class="btn-gold mt-3">
                    <i class="bi bi-whatsapp"></i> Chiedi Indicazioni
                </a>
            </div>
            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
                <div class="map-section">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3015.8!2d14.696!3d37.837!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzfCsDUwJzEzLjIiTiAxNMKwNDEnNDUuNiJF!5e0!3m2!1sit!2sit!4v1"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Mappa Agriturismo Leanza La Baita"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
