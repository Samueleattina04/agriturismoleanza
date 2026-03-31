@extends('layouts.app')

@section('content')

<section class="page-hero"
    style="background-image:url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1600&q=80');">
    <div class="container">
        <div class="hero-content text-center text-lg-start">
            <span class="section-script" style="color:var(--gold-light);">La nostra storia</span>
            <h1>Chi Siamo</h1>
            <p class="hero-subtitle">Una famiglia siciliana che da generazioni custodisce le tradizioni dei Monti Nebrodi.</p>
            <div class="hero-breadcrumb">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
                <i class="bi bi-chevron-right" style="font-size:.75rem;"></i>
                <span>Chi Siamo</span>
            </div>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-script">Le nostre origini</span>
                <h2 class="section-title">La Famiglia Leanza<br>e i Monti Nebrodi</h2>
                <div class="section-divider"></div>
                <p>La storia dell'Agriturismo Leanza La Baita affonda le radici nella tradizione contadina siciliana. La famiglia Leanza vive e lavora su questi monti da generazioni, custodendo con amore le pratiche agricole e pastorali che hanno plasmato l'identità di questo territorio.</p>
                <p>Quello che è iniziato come un semplice allevamento di maiale nero dei Nebrodi si è trasformato, nel tempo, in un progetto di accoglienza rurale autentico, dove ogni ospite diventa parte della nostra famiglia, condividendo la tavola, le passeggiate nel bosco e i ritmi lenti della vita di montagna.</p>
                <p>La nostra filosofia è semplice: offrire ciò che la terra ci dà, preparato con le mani e con il cuore, secondo le ricette della nonna. Niente compromessi, niente artifici — solo genuinità.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80"
                         alt="Campi e boschi dei Nebrodi" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-py bg-cream">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-script">I nostri valori</span>
            <h2 class="section-title">Cosa ci rende Speciali</h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            @foreach([
                ['icon'=>'bi-heart-fill','color'=>'#c8952a','title'=>'Passione','desc'=>'Ogni mattina ci svegliamo con la stessa passione dei nostri nonni: coltivare, allevare e accogliere con amore genuino.'],
                ['icon'=>'bi-tree-fill','color'=>'#2d5a2d','title'=>'Natura','desc'=>'Siamo custodi di uno dei territori naturali più incontaminati d\'Italia. La preservazione del Parco dei Nebrodi è la nostra missione.'],
                ['icon'=>'bi-award-fill','color'=>'#c8952a','title'=>'Autenticità','desc'=>'Nessun compromesso sulla qualità. I nostri prodotti sono tutti locali, stagionali e preparati secondo le antiche ricette di famiglia.'],
                ['icon'=>'bi-people-fill','color'=>'#2d5a2d','title'=>'Accoglienza','desc'=>'Ogni ospite è un amico. L\'ospitalità siciliana non è solo un concetto per noi — è il modo in cui viviamo ogni giorno.'],
            ] as $item)
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="text-center p-4 bg-white rounded-4 shadow-sm h-100">
                    <div style="width:70px;height:70px;background:{{ $item['color'] }}22;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:{{ $item['color'] }};">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>
                    <h5 style="color:var(--green-dark);">{{ $item['title'] }}</h5>
                    <p style="font-size:.88rem;">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                <span class="section-script">La nostra posizione</span>
                <h2 class="section-title">Un Luogo Unico<br>sulla Via dei Parchi</h2>
                <div class="section-divider"></div>
                <p>Situati sulla <strong>SS.120 al km 152</strong>, tra i comuni di Cesaro e Troina, ci troviamo esattamente al cuore della <em>Via dei Parchi</em> siciliana — un percorso straordinario che attraversa quattro aree naturali protette:</p>
                <div class="row g-2 mt-2">
                    @foreach(['Parco dell\'Alcantara','Parco dell\'Etna','Parco dei Nebrodi','Parco delle Madonie'] as $park)
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-tree-fill text-green"></i>
                            <span style="font-size:.88rem;font-weight:700;">{{ $park }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                <p class="mt-3">A <strong>1000 metri di altitudine</strong>, siamo la base ideale per esplorare queste meraviglie naturali, con i nostri sentieri di trekking e le escursioni guidate in 4x4.</p>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80"
                         alt="Via dei Parchi Sicilia" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <span class="section-script" style="color:var(--gold-light);font-size:1.4rem;">Vieni a trovarci</span>
        <h2>Fai Parte della Nostra Storia</h2>
        <p>Ogni soggiorno all'Agriturismo Leanza La Baita è un capitolo da aggiungere alla nostra storia comune.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('contatti') }}" class="btn-gold">
                <i class="bi bi-calendar-check"></i> Prenota Ora
            </a>
            <a href="{{ route('alloggi') }}" class="btn-outline-light-custom">
                <i class="bi bi-house-heart"></i> Vedi gli Alloggi
            </a>
        </div>
    </div>
</section>

@endsection
