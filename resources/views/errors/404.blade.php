<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina non trovata – Agriturismo Leanza La Baita</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --green-dark: #1e3a1e;
            --gold: #c8952a;
            --cream: #f8f4ed;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: var(--green-dark);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Lato', sans-serif;
            background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1600&q=60');
            background-size: cover; background-position: center;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background: rgba(20,40,10,.82);
        }
        .error-box {
            position: relative; z-index: 1;
            text-align: center; padding: 3rem 2rem;
            max-width: 560px; width: 90%;
        }
        .error-script {
            font-family: 'Dancing Script', cursive;
            color: var(--gold); font-size: 1.4rem;
            display: block; margin-bottom: .5rem;
        }
        .error-code {
            font-family: 'Playfair Display', serif;
            font-size: clamp(5rem, 15vw, 9rem);
            color: rgba(255,255,255,.12);
            line-height: 1; letter-spacing: -.02em;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            color: #fff; font-size: clamp(1.6rem, 4vw, 2.4rem);
            margin: .5rem 0 1rem;
        }
        p { color: rgba(255,255,255,.7); font-size: 1rem; line-height: 1.7; margin-bottom: 2rem; }
        .btn-home {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--gold); color: #3b2314;
            border-radius: 50px; padding: .75rem 2rem;
            font-weight: 700; font-size: .9rem;
            text-transform: uppercase; letter-spacing: .1em;
            text-decoration: none; transition: all .3s ease;
        }
        .btn-home:hover { background: #e5b84a; transform: translateY(-2px); }
        .nav-links {
            display: flex; justify-content: center;
            flex-wrap: wrap; gap: 1.5rem; margin-top: 2rem;
        }
        .nav-links a {
            color: rgba(255,255,255,.6); font-size: .85rem;
            text-decoration: none; transition: color .3s;
        }
        .nav-links a:hover { color: var(--gold); }
    </style>
</head>
<body>
    <div class="error-box">
        <span class="error-script">Agriturismo Leanza La Baita</span>
        <div class="error-code">404</div>
        <h1>Pagina non trovata</h1>
        <p>La pagina che stai cercando non esiste o è stata spostata.<br>Torna alla home e continua a esplorare il nostro agriturismo.</p>
        <a href="/" class="btn-home">
            <i class="bi bi-house-heart"></i> Torna alla Home
        </a>
        <nav class="nav-links">
            <a href="/alloggi">Alloggi</a>
            <a href="/ristorante">Ristorante</a>
            <a href="/attivita">Attività</a>
            <a href="/contatti">Contatti</a>
        </nav>
    </div>
</body>
</html>
