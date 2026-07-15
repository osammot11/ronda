@extends('layouts.app')

@section('content')
    <main>
        <section>
            <h1>Contatti</h1>
            <p class="top-margin-large">Per informazioni su iscrizioni, Ronde e aspetti organizzativi puoi scrivere allo staff della Ronda Ghibellina.</p>
            <a href="mailto:info@rondaghibellina-trail.com" class="btn top-margin-xl mobile-fullwidth">Scrivici</a>
        </section>

        <section class="grid-2">
            <div class="card">
                <h2>Email</h2>
                <p class="top-margin-large"><a class="hyperlink" href="mailto:info@rondaghibellina-trail.com">info@rondaghibellina-trail.com</a></p>
            </div>
            <div class="card">
                <h2>Luogo evento</h2>
                <p class="top-margin-large">Castiglion Fiorentino, Toscana.</p>
            </div>
        </section>
    </main>
@endsection
