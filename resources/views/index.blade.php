@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
            <div class="container py-5">
                <h1 class="mb-3">The table is already set</h1>
                <p>Merry is a holiday house for long dinners, wrapped gifts, and pine branches lit along the mantel.</p>
                <p>Come for the evening</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Through the rooms</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
                        <h3 class="h4">The long table</h3>
                        <p>Candles, pine, and places set before anyone arrives.</p>
                    </div>
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/second.jpg') }}" alt="">
                        <h3 class="h4">Gifts at the side</h3>
                        <p>Paper and ribbon stacked beside a pine branch, waiting for the hour they are opened.</p>
                    </div>
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/third.jpg') }}" alt="">
                        <h3 class="h4">Mantel lights</h3>
                        <p>Warm string lights in the greenery, low enough to leave the room quiet.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/third.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">A house that keeps the season</h2>
                        <p>We set the table, stack the gifts, and light the mantel. Guests bring the evening and leave the work to the house.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Evenings we keep</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <h3 class="h4">Dinner</h3>
                        <p>One long table, candles lit, courses served in the room.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Gift hour</h3>
                        <p>Wrapped parcels opened beside the pine branch.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Late light</h3>
                        <p>Pine and small lights after the plates are cleared.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">The door stays open in December</h2>
                <p>Dinner starts at dusk. The mantel stays lit after the plates are gone.</p>
            </div>
        </section>
    </div>

@endsection
