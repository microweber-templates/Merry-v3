@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
<section class="section"><div class="container py-5"><div class="row align-items-center gy-4"><div class="col-lg-6"><h1 class="mb-3">Hello World merry</h1><p>Template: Merry</p></div><div class="col-lg-6"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/hero.jpg') }}" alt=""/></div></div></div></section>
<section class="section"><div class="container py-5"><div class="row gy-4"><div class="col-md-6"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/second.jpg') }}" alt=""/></div><div class="col-md-6"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/third.jpg') }}" alt=""/></div></div></div></section>
    </div>

@endsection
