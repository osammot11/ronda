@extends('layouts.app')

@push('head')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "Ronda Ghibellina",
        "url": "https://www.rondaghibellina-trail.com/",
        "inLanguage": "it"
    }
    </script>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "SportsEvent",
        "name": "Ronda Ghibellina 2026",
        "startDate": "2026-01-24",
        "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
        "eventStatus": "https://schema.org/EventScheduled",
        "url": "https://www.rondaghibellina-trail.com/",
        "description": "Trail running a Castiglion Fiorentino, tra creste, borghi, boschi e sentieri della Val di Chio.",
        "location": {
            "@@type": "Place",
            "name": "Castiglion Fiorentino",
            "address": {
                "@@type": "PostalAddress",
                "addressLocality": "Castiglion Fiorentino",
                "addressRegion": "Toscana",
                "addressCountry": "IT"
            }
        },
        "organizer": {
            "@@type": "Organization",
            "name": "Comitato Organizzazione Ronda Ghibellina",
            "url": "https://www.rondaghibellina-trail.com/"
        }
    }
    </script>
@endpush

@section('content')
    <div class="home-hero">
        <section class="hero-height light-color center-items hero-content">
            <h3 class="primary-color">XVI Edizione · 24-25 gennaio 2026</h3>
            <h1 class="top-margin-large hero-title">RONDA GHIBELLINA</h1>
            <p class="top-margin-large hero-copy">Trail running a Castiglion Fiorentino.<br>Quattro ronde, una sola sfida sulle creste della Val di Chio.</p>
            <a href="/iscrizione" class="btn top-margin-xl">Iscriviti</a>
        </section>

        <section>
            <div class="countdown" id="countdown" aria-label="Conto alla rovescia per la Ronda Ghibellina 2026">
                <div class="time-box">
                    <h2 id="days">00</h2>
                    <small>Giorni</small>
                </div>
                <div class="time-box">
                    <h2 id="hours">00</h2>
                    <small>Ore</small>
                </div>
                <div class="time-box">
                    <h2 id="minutes">00</h2>
                    <small>Minuti</small>
                </div>
                <div class="time-box">
                    <h2 id="seconds">00</h2>
                    <small>Secondi</small>
                </div>
            </div>
        </section>
    </div>

    <main>
        <section class="grid-2 intro-section">
            <div>
                <h2>Il giro di Ronda comincia qui.</h2>
                <p class="top-margin-large">
                    La Ronda Ghibellina porta i runner tra terrazzamenti, borghi, rocche, boschi e sentieri di cresta intorno a Castiglion Fiorentino.
                </p>
                <p class="top-margin-large">
                    Una corsa di carattere, con distanze diverse per chi vuole misurarsi con il trail, la salita e il paesaggio della Toscana più ruvida.
                </p>
            </div>
            <div class="card">
                <div class="hero-top">

                    <div class="titolo-box center-text" id="titoloBox">
                        <div class="numero iscritti-title">{{ $totalIscritti }}</div>
                        <div class="label iscritti-subtitle">iscritti</div>
                    </div>
                </div>
                <p class="iscritti-paragraph top-margin-large center-text">
                    Trail runner e camminatori tornano ogni anno per vivere la Ronda. Se vuoi esserci, <a class="main-text-color" href="/iscrizione">iscriviti</a>.
                </p>
            </div>
        </section>

        <section id="percorsi">
            <h2 class="center-text">Le Ronde</h2>
            <div class="grid-2 top-margin-xl">
                <div class="card route-card stack-mid">
                    <span class="route-badge route-rosa">D+ 3700</span>
                    <h3>Ronda Ghibellina PLUS</h3>
                    <p>La prova più completa: creste, salite e tratti tecnici per chi cerca una giornata piena di trail.</p>
                    <a href="/iscrizione?percorso=Ronda%20Ghibellina%20PLUS" class="btn mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-gialla">D+ 2500</span>
                    <h3>Ronda Ghibellina</h3>
                    <p>Il tracciato simbolo: intenso, panoramico, disegnato per correre nel cuore della Val di Chio.</p>
                    <a href="/iscrizione?percorso=Ronda%20Ghibellina" class="btn mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-nera">D+ 1200</span>
                    <h3>Ronda Assassina</h3>
                    <p>Una distanza più corta ma decisa, per chi vuole una sfida asciutta, veloce e senza sconti.</p>
                    <a href="/iscrizione?percorso=Ronda%20Assassina" class="btn mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-bianca">D+ 700</span>
                    <h3>Ronda Minima</h3>
                    <p>Il primo passo nel mondo Ronda: sentieri, dislivello e atmosfera ghibellina in formato accessibile.</p>
                    <a href="/iscrizione?percorso=Ronda%20Minima" class="btn mobile-fullwidth">Iscriviti</a>
                </div>
            </div>
        </section>

        <section class="sgranar-band">
            <div>
                <h2>Trail, storia e territorio</h2>
                <p class="top-margin-large">
                    Castelli, mura, strade bianche e boschi diventano il terreno di gara: una Ronda da correre con gambe, testa e cuore.
                </p>
            </div>
            <a href="/iscrizione" class="btn btn-2 top-margin-large mobile-fullwidth">Accetto la sfida</a>
        </section>

        <section id="programma">
            <h2 class="center-text">L’esperienza Ronda</h2>
            <div class="grid-3 top-margin-xl">
                <div class="card program-card">
                    <h3>Corsa</h3>
                    <ul class="program-list">
                        <li><strong>Trail</strong> Quattro percorsi con dislivelli progressivi.</li>
                        <li><strong>Ritmo</strong> Salite, discese e tratti da gestire con lucidità.</li>
                        <li><strong>Resistenza</strong> Dalla Minima alla PLUS, scegli la tua Ronda.</li>
                    </ul>
                </div>

                <div class="card program-card">
                    <h3>Natura</h3>
                    <ul class="program-list">
                        <li><strong>Paesaggio</strong> Creste, borri, oliveti e boschi.</li>
                        <li><strong>Territorio</strong> Castiglion Fiorentino e la Val di Chio.</li>
                        <li><strong>Passo</strong> Tecnica e concentrazione su sentieri veri.</li>
                    </ul>
                </div>

                <div class="card program-card">
                    <h3>Cultura</h3>
                    <ul class="program-list">
                        <li><strong>Borghi</strong> Rocche, pietra e memorie medievali.</li>
                        <li><strong>Storia</strong> Terre ghibelline e racconti di confine.</li>
                        <li><strong>Comunità</strong> Un evento costruito con il territorio.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section>
            <div class="grid-2 top-margin-xl visual-section">
                <img src="/images/ronda-ghibellina/territorio.webp" alt="Runner sui sentieri in cresta della Ronda Ghibellina" width="1920" height="1277" loading="lazy" decoding="async">
                <div>
                    <h2>Castiglion Fiorentino chiama</h2>
                    <p class="top-margin-large">Un weekend di gara tra paesaggio, fatica e festa: la Ronda Ghibellina è trail, territorio e voglia di arrivare in fondo.</p>
                    <a href="/iscrizione" class="btn top-margin-xl mobile-fullwidth">Partecipa</a>
                </div>
            </div>
        </section>

        <section class="faq-section">
            <h2>Domande frequenti</h2>

            <div class="faq-accordion top-margin-xl">
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Quando si svolge la Ronda Ghibellina 2026?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">L’edizione 2026 è indicata per il weekend del 24-25 gennaio 2026.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Quali Ronde posso scegliere?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Sono disponibili Ronda Ghibellina PLUS, Ronda Ghibellina, Ronda Assassina e Ronda Minima.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Dove si sviluppa il percorso?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Il racconto segue Castiglion Fiorentino e i sentieri della Val di Chio, in Toscana.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Come acquisto i biglietti?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Puoi acquistare il tuo biglietto online dalla pagina <a href="/iscrizione" class="hyperlink">Iscrizione</a>.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="/homepage-countdown.js?v=2.0"></script>
    <script src="/accordion.js"></script>
@endpush
