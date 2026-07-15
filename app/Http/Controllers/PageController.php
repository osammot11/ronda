<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Throwable;

class PageController extends Controller
{
    private const PAGES = [
        '' => [
            'view' => 'pages.home',
            'title' => 'Ronda Ghibellina 2026 | Trail Running in Toscana',
            'description' => 'Ronda Ghibellina 2026: trail running a Castiglion Fiorentino, tra creste, boschi e sentieri della Val di Chio.',
            'canonical' => 'https://www.rondaghibellina-trail.com/',
            'bodyClass' => 'home-page',
        ],
        'contattaci' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Ronda Ghibellina 2026',
            'description' => 'Contatta lo staff della Ronda Ghibellina per informazioni su iscrizioni, Ronde e organizzazione.',
            'canonical' => 'https://www.rondaghibellina-trail.com/contatti',
        ],
        'contatti' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Ronda Ghibellina 2026',
            'description' => 'Contatta lo staff della Ronda Ghibellina per informazioni su iscrizioni, Ronde e organizzazione.',
            'canonical' => 'https://www.rondaghibellina-trail.com/contatti',
        ],
        'cookie-policy' => [
            'view' => 'pages.cookie-policy',
            'title' => 'Cookie Policy | Ronda Ghibellina',
            'description' => 'Informativa sull\'uso dei cookie tecnici e di preferenza del sito Ronda Ghibellina.',
            'canonical' => 'https://www.rondaghibellina-trail.com/cookie-policy',
        ],
        'partnership' => [
            'view' => 'pages.partnership',
            'title' => 'Partner | Ronda Ghibellina 2026',
            'description' => 'Pagina partner della Ronda Ghibellina 2026.',
            'canonical' => 'https://www.rondaghibellina-trail.com/partnership',
        ],
        'privacy-policy' => [
            'view' => 'pages.privacy-policy',
            'title' => 'Privacy Policy | Ronda Ghibellina',
            'description' => 'Informativa privacy per iscrizioni e contatti del sito Ronda Ghibellina.',
            'canonical' => 'https://www.rondaghibellina-trail.com/privacy-policy',
        ],
        'regolamento' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamento | Ronda Ghibellina 2026',
            'description' => 'Regolamento sintetico della Ronda Ghibellina: partecipazione, biglietti, responsabilità, Ronde e indicazioni utili.',
            'canonical' => 'https://www.rondaghibellina-trail.com/regolamento',
        ],
        'termini-condizioni' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamento | Ronda Ghibellina 2026',
            'description' => 'Regolamento sintetico della Ronda Ghibellina: partecipazione, biglietti, responsabilità, Ronde e indicazioni utili.',
            'canonical' => 'https://www.rondaghibellina-trail.com/regolamento',
        ],
    ];

    private const HOME_ALIASES = [
        'come-arrivare',
        'gallery',
        'orario',
        'percorsi',
        'ricettivita',
        'styleguide',
    ];

    public function show(?string $slug = ''): Response
    {
        $slug = trim((string) $slug, '/');
        $slug = Str::replaceEnd('.php', '', $slug);

        if (in_array($slug, self::HOME_ALIASES, true)) {
            $slug = '';
        }

        abort_unless(array_key_exists($slug, self::PAGES), 404);

        $page = self::PAGES[$slug];
        $data = [
            'title' => $page['title'],
            'description' => $page['description'],
            'canonical' => $page['canonical'],
            'bodyClass' => $page['bodyClass'] ?? '',
        ];

        if ($page['view'] === 'pages.home') {
            try {
                $data['totalIscritti'] = Ticket::whereNotNull('unique_ticket_code')->count();
            } catch (Throwable $e) {
                $data['totalIscritti'] = 0;
            }
        }

        return response()->view($page['view'], $data);
    }
}
