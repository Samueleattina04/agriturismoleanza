@extends('layouts.app')

@section('content')

<section class="page-hero"
    style="background-image:url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1600&q=80');">
    <div class="container">
        <div class="hero-content text-center text-lg-start">
            <span class="section-script" style="color:var(--gold-light);">Siamo qui per te</span>
            <h1>Contatti & Prenotazioni</h1>
            <p class="hero-subtitle">Contattaci per informazioni, disponibilità e prenotazioni. Risponderemo nel più breve tempo possibile.</p>
            <div class="hero-breadcrumb">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
                <i class="bi bi-chevron-right" style="font-size:.75rem;"></i>
                <span>Contatti</span>
            </div>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">

        @if(session('success'))
        <div class="alert-success-custom mb-4" role="alert" data-aos="fade-down">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
        @endif

        <div class="row g-5">

            {{-- Contact Info --}}
            <div class="col-lg-5" data-aos="fade-right">
                <div class="contact-info-card">
                    <h3>Informazioni di Contatto</h3>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <strong>Indirizzo</strong>
                            <p>Contrada Sciammo, SS.120 km 152<br>98033 Cesaro (ME) – Sicilia<br>Tra Cesaro e Troina</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                        <div>
                            <strong>Telefono</strong>
                            <p><a href="tel:+393208687666">320 86 87 666</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
                        <div>
                            <strong>Email</strong>
                            <p><a href="mailto:leanzaturismorurale@gmail.com">leanzaturismorurale@gmail.com</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-clock"></i></div>
                        <div>
                            <strong>Orari di Risposta</strong>
                            <p>Lunedì – Domenica<br>8:00 – 21:00</p>
                        </div>
                    </div>

                    <hr style="border-color:rgba(255,255,255,.1);margin:1.5rem 0;">

                    <p style="color:rgba(255,255,255,.65);font-size:.85rem;margin-bottom:1rem;">Seguici sui social:</p>
                    <div class="d-flex gap-3">
                        <a href="https://www.facebook.com/turismorurale.leanza" target="_blank" rel="noopener" class="social-link" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://wa.me/393208687666" target="_blank" rel="noopener" class="social-link" aria-label="WhatsApp" style="background:#25d366;">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>

                    <a href="https://wa.me/393208687666?text=Salve!%20Vorrei%20informazioni%20sull%27agriturismo." target="_blank" rel="noopener" class="btn-whatsapp-footer mt-4 d-inline-flex">
                        <i class="bi bi-whatsapp me-2"></i> Scrivici su WhatsApp
                    </a>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="col-lg-7" data-aos="fade-left">
                <div class="contact-form-card">
                    <h3>Inviaci un Messaggio</h3>
                    <p class="mb-4" style="color:var(--text-mid);font-size:.9rem;">Compila il modulo e ti risponderemo al più presto. Puoi anche scriverci direttamente su WhatsApp per una risposta immediata.</p>

                    <form action="{{ route('contatti.store') }}" method="POST" novalidate autocomplete="off">
                        {{-- Honeypot anti-spam: nascosto con CSS, i bot lo compilano --}}
                        <div style="display:none;" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Nome e Cognome *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}"
                                    placeholder="Mario Rossi" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Indirizzo Email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}"
                                    placeholder="mario@esempio.it" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Numero di Telefono</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                    id="phone" name="phone" value="{{ old('phone') }}"
                                    placeholder="+39 320 0000000">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="subject">Oggetto *</label>
                                <select class="form-select @error('subject') is-invalid @enderror"
                                    id="subject" name="subject" required>
                                    <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Seleziona un oggetto</option>
                                    <option value="Prenotazione Alloggio" {{ old('subject') === 'Prenotazione Alloggio' ? 'selected' : '' }}>Prenotazione Alloggio</option>
                                    <option value="Prenotazione Ristorante" {{ old('subject') === 'Prenotazione Ristorante' ? 'selected' : '' }}>Prenotazione Ristorante</option>
                                    <option value="Informazioni Attività" {{ old('subject') === 'Informazioni Attività' ? 'selected' : '' }}>Informazioni Attività</option>
                                    <option value="Organizzazione Evento" {{ old('subject') === 'Organizzazione Evento' ? 'selected' : '' }}>Organizzazione Evento</option>
                                    <option value="Informazioni Generali" {{ old('subject') === 'Informazioni Generali' ? 'selected' : '' }}>Informazioni Generali</option>
                                </select>
                                @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message">Messaggio *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                    id="message" name="message" rows="5"
                                    placeholder="Scrivi il tuo messaggio qui... (date di soggiorno, numero di persone, richieste particolari...)"
                                    required>{{ old('message') }}</textarea>
                                @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start gap-2">
                                    <input type="checkbox" id="privacy" name="privacy" class="form-check-input mt-1" required>
                                    <label class="form-check-label" for="privacy" style="font-size:.85rem;color:var(--text-mid);">
                                        Ho letto e accetto la <a href="#" class="text-green fw-bold">Privacy Policy</a>. Acconsento al trattamento dei dati personali ai sensi del GDPR.
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn-gold w-100 justify-content-center" style="font-size:1rem;padding:.85rem 2rem;">
                                    <i class="bi bi-send"></i> Invia il Messaggio
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Map --}}
<section class="section-py bg-cream">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="section-script">Come raggiungerci</span>
            <h2 class="section-title">Dove Siamo</h2>
            <div class="section-divider center"></div>
        </div>
        <div class="map-section" data-aos="fade-up" data-aos-delay="100">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3015.8!2d14.696!3d37.837!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzfCsDUwJzEzLjIiTiAxNMKwNDEnNDUuNiJF!5e0!3m2!1sit!2sit!4v1"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="Mappa Agriturismo Leanza La Baita"></iframe>
        </div>
        <div class="row g-4 mt-4 text-center">
            <div class="col-md-4" data-aos="fade-up">
                <i class="bi bi-car-front-fill text-gold fs-2 mb-2 d-block"></i>
                <h5>In Auto</h5>
                <p style="font-size:.88rem;">Percorrere la SS.120 fino al km 152, tra Cesaro e Troina. Navigatore: "Contrada Sciammo, Cesaro (ME)".</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="80">
                <i class="bi bi-train-front-fill text-gold fs-2 mb-2 d-block"></i>
                <h5>In Treno</h5>
                <p style="font-size:.88rem;">Stazione più vicina: Troina o Cesaro. Disponibile servizio navetta su prenotazione dall'agriturismo.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="160">
                <i class="bi bi-airplane-fill text-gold fs-2 mb-2 d-block"></i>
                <h5>In Aereo</h5>
                <p style="font-size:.88rem;">Aeroporto di Catania Fontanarossa (a ~80 km). Aeroporto di Palermo Falcone Borsellino (a ~120 km).</p>
            </div>
        </div>
    </div>
</section>

@endsection
