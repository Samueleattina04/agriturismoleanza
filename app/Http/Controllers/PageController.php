<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $seo = [
            'title' => 'Agriturismo Leanza La Baita – La Baita più alta della Sicilia | Nebrodi',
            'description' => 'Scopri l\'Agriturismo Leanza La Baita, immerso nei Monti Nebrodi a 1000m di altitudine. Cucina tradizionale siciliana, alloggi rustici e attività outdoor tra natura incontaminata.',
            'keywords' => 'agriturismo sicilia, agriturismo nebrodi, baita sicilia, vacanza natura sicilia, agriturismo messina, casaro troina, trekking nebrodi',
            'canonical' => route('home'),
        ];
        return view('pages.home', compact('seo'));
    }

    public function chiSiamo()
    {
        $seo = [
            'title' => 'Chi Siamo – Agriturismo Leanza La Baita | Storia e Valori',
            'description' => 'La storia della famiglia Leanza e della loro passione per la terra dei Nebrodi. Un agriturismo a conduzione familiare che custodisce le tradizioni siciliane.',
            'keywords' => 'chi siamo agriturismo leanza, storia agriturismo nebrodi, famiglia leanza sicilia',
            'canonical' => route('chi-siamo'),
        ];
        return view('pages.chi-siamo', compact('seo'));
    }

    public function alloggi()
    {
        $seo = [
            'title' => 'Alloggi – Agriturismo Leanza La Baita | Camere Rustiche Nebrodi',
            'description' => 'Camere confortevoli e accoglienti immersi nel bosco dei Nebrodi a 1000 metri di altitudine. Vivi un soggiorno autentico nell\'agriturismo più alto della Sicilia.',
            'keywords' => 'camere agriturismo nebrodi, alloggi sicilia montagna, b&b nebrodi sicilia, camere vista bosco',
            'canonical' => route('alloggi'),
        ];
        return view('pages.alloggi', compact('seo'));
    }

    public function ristorante()
    {
        $seo = [
            'title' => 'Ristorante – Agriturismo Leanza La Baita | Cucina Tradizionale Nebrodi',
            'description' => 'Gustare i sapori autentici dei Monti Nebrodi: maiale nero, castrato, formaggi artigianali e salumi tipici. Cucina a km zero con prodotti del nostro allevamento.',
            'keywords' => 'ristorante agriturismo nebrodi, cucina siciliana tipica, maiale nero nebrodi, castrato siciliano, formaggi nebrodi',
            'canonical' => route('ristorante'),
        ];
        return view('pages.ristorante', compact('seo'));
    }

    public function attivita()
    {
        $seo = [
            'title' => 'Attività – Agriturismo Leanza La Baita | Trekking e Outdoor Nebrodi',
            'description' => 'Trekking, mountain bike, escursioni fuoristrada e molto altro nei Monti Nebrodi. Esplora il Parco dei Nebrodi con la nostra guida esperta.',
            'keywords' => 'trekking nebrodi, mountain bike sicilia, escursioni parco nebrodi, attività outdoor sicilia montagna',
            'canonical' => route('attivita'),
        ];
        return view('pages.attivita', compact('seo'));
    }

    public function galleria()
    {
        $seo = [
            'title' => 'Galleria Foto – Agriturismo Leanza La Baita | Immagini Nebrodi',
            'description' => 'Sfoglia la galleria fotografica dell\'Agriturismo Leanza La Baita: paesaggi mozzafiato dei Nebrodi, camere accoglienti e i piatti della tradizione siciliana.',
            'keywords' => 'foto agriturismo nebrodi, galleria immagini sicilia montagna, foto baita sicilia',
            'canonical' => route('galleria'),
        ];
        return view('pages.galleria', compact('seo'));
    }

    public function contatti()
    {
        $seo = [
            'title' => 'Contatti – Agriturismo Leanza La Baita | Prenota il tuo Soggiorno',
            'description' => 'Contatta l\'Agriturismo Leanza La Baita per informazioni e prenotazioni. Siamo in Contrada Sciammo, SS.120 km 152, tra Cesaro e Troina (Messina).',
            'keywords' => 'contatti agriturismo leanza, prenotazioni agriturismo nebrodi, come arrivare agriturismo sicilia',
            'canonical' => route('contatti'),
        ];
        return view('pages.contatti', compact('seo'));
    }
}
