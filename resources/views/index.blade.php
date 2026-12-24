@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap">
<style>
    html, body.Merry { overflow-x: hidden; }
    body.Merry .navigation-holder,
    body.Merry .footer-background { display: none !important; }
    .now-page { background: #fff; color: #181E4E; font-family: Poppins, "Segoe UI", sans-serif; }
    .now-page h1, .now-page h2, .now-page h3, .now-page h4, .now-page p, .now-page a, .now-page button, .now-page input, .now-page li, .now-page small, .now-page span { font-family: Poppins, "Segoe UI", sans-serif; }
    .now-page h1, .now-page h2, .now-page h3, .now-page h4, .now-page p { color: #181E4E; }
    .now-page a { text-decoration: none; }
    .now-wrap { width: min(1140px, calc(100% - 40px)); margin: 0 auto; }
    .now-on-navy, .now-on-navy h1, .now-on-navy h2, .now-on-navy p, .now-on-navy a, .now-on-navy li { color: #fff; }
    .now-page a.now-green { background: #61efb3; color: #181E4E; border: 1px solid #61efb3; }
    .now-page a.now-ghost { background: transparent; color: #fff; border: 1px solid #61efb3; }
    .now-page a.now-navy,
    .now-page button.now-navy { background: #181E4E; color: #fff; border: 1px solid #181E4E; cursor: pointer; }
    .now-page a.now-brand, .now-brand { color: #fff; font-weight: 700; letter-spacing: 0.08em; }
    .now-header { background: #181E4E; position: relative; }
    .now-bar { display: flex; align-items: center; justify-content: space-between; gap: 18px; min-height: 74px; flex-wrap: nowrap; }
    .now-brand { display: flex; align-items: center; gap: 8px; font-size: 18px; flex: 0 0 auto; }
    .now-mark { width: 28px; height: 28px; border-radius: 50%; background: #61efb3; color: #181E4E; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
    .now-menu-input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .now-toggle { display: none; width: 42px; height: 42px; align-items: center; justify-content: center; color: #fff; font-size: 26px; line-height: 1; cursor: pointer; flex: 0 0 auto; }
    .now-nav { display: flex; gap: 22px; margin: 0; padding: 0; list-style: none; flex-wrap: nowrap; }
    .now-nav a { color: #fff; font-size: 16px; white-space: nowrap; }
    .now-btn { display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box; width: auto; padding: 10px 18px; border-radius: 4px; font-size: 14px; font-weight: 500; white-space: nowrap; }
    .now-header .now-btn.now-green { flex: 0 0 auto; width: 218px; height: 58px; padding: 0; font-size: 20px; }
    .now-hero { background: #181E4E; padding: 18px 0 0; position: relative; }
    .now-hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 24px; align-items: center; }
    .now-hero h1 { margin: 0 0 16px; color: #fff; font-size: 62px; line-height: 124px; font-weight: 700; width: 522px; max-width: 100%; white-space: nowrap; }
    .now-hero p { color: #fff; max-width: 520px; line-height: 1.6; }
    .now-hero-actions { display: flex; flex-wrap: nowrap; gap: 12px; margin-top: 26px; }
    .now-hero-actions .now-btn { width: auto; flex: 0 0 auto; }
    .now-hero-photo { position: relative; display: block; width: 364px; margin-left: auto; }
    .now-hero-photo img.now-host { width: 364px; height: 550px; object-fit: cover; object-position: center top; display: block; }
    .now-player { display: block; position: absolute; left: 0; top: 496px; width: 364px; height: 69px; margin: 0; object-fit: cover; }
    .now-bars { display: block; width: 100%; height: 42px; object-fit: cover; mix-blend-mode: screen; margin-top: 6px; }
    .now-logos { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; align-items: center; padding: 14px 0 8px; background: #fff; }
    .now-logos img { max-width: 150px; width: 100%; height: 42px; object-fit: contain; margin: 0 auto; display: block; }
    .now-block { padding: 64px 0 20px; }
    .now-block h2 { margin: 0 0 10px; font-size: 36px; font-weight: 700; }
    .now-muted { color: #737272; }
    .now-page p.now-muted { color: #737272; }
    .now-week { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; margin-top: 28px; }
    .now-week article { border: 2px solid #181E4E; padding: 10px 10px 18px; }
    .now-week img.now-cover { width: 229px; height: 350px; object-fit: cover; display: block; }
    .now-eps img { width: 210px; height: 350px; object-fit: cover; display: block; }
    .now-wave { display: block; width: 70%; height: 28px; object-fit: contain; margin: 14px auto; mix-blend-mode: multiply; }
    .now-week h3, .now-eps h3 { margin: 8px 0; font-size: 16px; font-weight: 600; text-align: left; }
    .now-week p { margin: 0; color: #737272; font-size: 14px; text-align: left; }
    .now-center { text-align: center; margin-top: 18px; }
    .now-eps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; margin-top: 28px; }
    .now-eps h2 { text-align: center; }
    .now-eps h3 { font-size: 15px; }
    .now-eps small { color: #737272; }
    .now-reg { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
    .now-stats { display: flex; gap: 28px; margin-top: 28px; }
    .now-stats strong { display: block; font-size: 28px; color: #181E4E; }
    .now-stats span { color: #737272; font-size: 13px; }
    .now-studio { width: 100%; height: auto; display: block; }
    .now-plans { text-align: center; }
    .now-switch { display: inline-flex; border: 1px solid #181E4E; margin: 22px 0; }
    .now-switch label { padding: 12px 28px; cursor: pointer; color: #181E4E; }
    .now-price-input { position: absolute; opacity: 0; pointer-events: none; }
    #now-weekly:checked ~ .now-switch label[for="now-weekly"],
    #now-monthly:checked ~ .now-switch label[for="now-monthly"] { background: #181E4E; color: #fff; }
    .now-set { display: none; grid-template-columns: repeat(3, 1fr); gap: 22px; text-align: left; }
    #now-weekly:checked ~ .now-set-weekly,
    #now-monthly:checked ~ .now-set-monthly { display: grid; }
    .now-card { border: 1px solid #181E4E; padding: 22px 18px 26px; display: flex; flex-direction: column; }
    .now-pill { display: inline-block; background: #181E4E; color: #fff; font-size: 12px; padding: 4px 10px; }
    .now-card .now-amount { margin: 14px 0 0; font-size: 50px; font-weight: 700; text-align: center; color: #181E4E; }
    .now-card .now-amount span { font-size: 36px; color: #181E4E; }
    .now-pill { order: 2; align-self: center; margin-top: auto; display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box; width: 140px; height: 38px; padding: 0; background: #181E4E; color: #fff; font-size: 16px; line-height: 1; }
    .now-set article:nth-child(2) .now-pill { width: 187px; height: 54px; }
    .now-set article:nth-child(3) .now-pill { width: 120px; height: 38px; }
    .now-card .now-per, .now-card .now-blurb { text-align: center; color: #737272; }
    .now-page .now-card .now-per, .now-page .now-card .now-blurb { color: #737272; }
    .now-card ul { margin: 16px 0 0; padding: 0; list-style: none; }
    .now-card li { display: flex; align-items: center; gap: 10px; margin: 12px 0; color: #181E4E; }
    .now-card li::before { content: ""; width: 14px; height: 14px; border: 2px solid #181E4E; border-radius: 50%; flex: 0 0 14px; background: transparent; }
    .now-card li:nth-child(n+3)::before { background: #181E4E; }
    .now-update { background: #181E4E; padding: 36px 0 48px; position: relative; overflow: hidden; }
    .now-update-stage { position: static; min-height: 480px; }
    .now-update-copy { position: relative; z-index: 1; max-width: 919px; width: min(919px, 100%); margin: 48px auto; }
    .now-update p { max-width: 520px; margin-left: auto; margin-right: auto; }
    .now-update h2 { color: #fff; text-align: center; font-size: 50px; line-height: 60px; width: 919px; max-width: 100%; margin-left: auto; margin-right: auto; }
    .now-update p { color: #fff; text-align: center; }
    .now-face { position: absolute; border-radius: 50%; object-fit: cover; }
    .now-face-1 { width: 97px; height: 98px; top: 62px; left: -175px; }
    .now-face-2 { width: 64px; height: 64px; top: 225px; left: -175px; }
    .now-face-3 { width: 96px; height: 96px; top: 213px; left: -28px; }
    .now-face-4 { width: 96px; height: 96px; top: 363px; left: -147px; }
    .now-face-5 { width: 139px; height: 139px; top: 20px; left: 1301px; }
    .now-face-6 { width: 95px; height: 94px; top: 194px; left: 1180px; }
    .now-face-7 { width: 116px; height: 115px; top: 353px; left: 1296px; }
    .now-mail { display: flex; flex-wrap: nowrap; align-items: stretch; gap: 0; max-width: 520px; margin: 22px auto 0; background: #fff; }
    .now-mail input { flex: 1 1 auto; min-width: 0; border: 0; padding: 12px 14px; color: #181E4E; }
    .now-mail button.now-navy { flex: 0 0 auto; white-space: nowrap; border-radius: 0; box-sizing: border-box; width: 249px; height: 58px; padding: 0; font-size: 16px; border: 1px solid #61efb3; }
    .now-footer { background: #10142b; color: #fff; padding: 48px 0 18px; }
    .now-footer-grid { display: grid; grid-template-columns: 1.4fr repeat(4, 1fr); gap: 28px; }
    .now-footer h3, .now-footer p, .now-footer a, .now-footer li { color: #fff; }
    .now-footer h3 { font-size: 16px; margin: 0 0 12px; }
    .now-footer ul { list-style: none; margin: 0; padding: 0; }
    .now-footer li { display: block; margin: 0; font-size: 14px; }
    .now-foot-link { display: block; padding: 10px 0; color: #fff; }
    .now-social { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 16px; }
    .now-social a { display: inline-flex; width: 36px; height: 36px; color: #fff; }
    .now-social svg { width: 36px; height: 36px; display: block; fill: currentColor; }
    .now-legal { display: flex; justify-content: space-between; gap: 12px; margin-top: 28px; padding-top: 14px; font-size: 12px; }
    .now-page .now-legal p, .now-page .now-legal a { color: #c9c9d4; font-size: 12px; }
    @media (max-width: 900px) {
        .now-hero-grid { grid-template-columns: 1fr; }
        .now-reg, .now-set, .now-footer-grid, .now-logos { grid-template-columns: 1fr 1fr; }
        .now-week, .now-eps { grid-template-columns: 1fr; }
        .now-week img.now-cover { width: min(257px, 100%); height: 350px; margin: 0 auto; }
        .now-eps img { width: min(337px, 100%); height: 350px; margin: 0 auto; }
        #now-weekly:checked ~ .now-set-weekly, #now-monthly:checked ~ .now-set-monthly { grid-template-columns: 1fr; }
        .now-hero h1 { font-size: 28px; line-height: 1.25; width: auto; max-width: 100%; color: #fff; }
        .now-hero-photo { width: 335px; max-width: 100%; margin: 12px auto 0; }
        .now-hero-photo img.now-host { width: 335px; max-width: 100%; height: 550px; }
        .now-player { position: static; width: 335px; max-width: 100%; height: 63px; top: auto; }
        .now-legal { display: grid; }
        .now-bar { display: flex; flex-direction: column; align-items: center; flex-wrap: nowrap; min-height: 0; gap: 17px; padding: 17px 0 12px; }
        .now-nav, .now-nav li, .now-nav a { display: none; width: 0; height: 0; min-width: 0; overflow: hidden; padding: 0; margin: 0; }
        .now-toggle { display: inline-flex; width: 56px; height: 49px; border: 1px solid #61efb3; color: #61efb3; font-size: 24px; box-sizing: border-box; }
        #now-menu:checked ~ .now-nav, #now-menu:checked ~ .now-nav a { display: none; width: 0; height: 0; }
        .now-header .now-btn.now-green { width: 218px; height: 58px; max-width: 100%; font-size: 20px; }
        .now-mail button.now-navy { width: min(325px, 100%); }
        .now-update-stage { display: flex; flex-direction: column; align-items: center; min-height: 0; gap: 22px; }
        .now-update-copy { order: -1; margin: 0 auto; }
        .now-face { position: static; left: auto; top: auto; right: auto; bottom: auto; }
        .now-update h2 { width: auto; }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="now-page">
    <header class="now-header now-on-navy">
        <div class="now-wrap now-bar">
            <a class="now-brand" href="{{ site_url() }}"><span class="now-mark">)))</span> NOWDKIES</a>
            <input class="now-menu-input" id="now-menu" type="checkbox" aria-label="Menu">
            <ul class="now-nav">
                <li><a href="{{ site_url() }}">Home</a></li>
                <li><a href="{{ site_url() }}episodes">Episodes</a></li>
                <li><a href="{{ site_url() }}#platform">Platform</a></li>
                <li><a href="{{ site_url() }}#pricing">Pricing</a></li>
            </ul>
            <a class="now-btn now-green" href="{{ site_url() }}episodes">Start Listening</a>
            <label class="now-toggle" for="now-menu" aria-label="Menu">☰</label>
        </div>
    </header>

    <section class="now-hero now-on-navy">
        <div class="now-wrap now-hero-grid">
            <div>
                <h1>A Podcast To Discuss<br>All Things Related To<br>The Workplace.</h1>
                <p>We Are must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system.</p>
                <div class="now-hero-actions">
                    <a class="now-btn now-green" href="{{ site_url() }}episodes">Start Listening</a>
                    <a class="now-btn now-ghost" href="{{ site_url() }}episodes">All Episodes</a>
                </div>
            </div>
            <div class="now-hero-photo">
                <img class="now-host" src="{{ template_asset('img/now/hero.png') }}" alt="Host in headphones smiling at a microphone">
                <img class="now-player" src="{{ template_asset('img/now/player.png') }}" alt="Episode player">
            </div>
        </div>
        <img class="now-bars" src="{{ template_asset('img/now/bars.png') }}" alt="">
    </section>

    <div class="now-wrap now-logos" aria-label="Logo strip">
        <img src="{{ template_asset('img/now/logo-1.png') }}" alt="WHITBREAD">
        <img src="{{ template_asset('img/now/logo-2.png') }}" alt="FrieslandCampina">
        <img src="{{ template_asset('img/now/logo-3.png') }}" alt="LAND O'LAKES, INC.">
        <img src="{{ template_asset('img/now/logo-4.png') }}" alt="WHITBREAD">
    </div>

    <section class="now-block" id="platform">
        <div class="now-wrap">
            <h2>Top Podcast For This Week</h2>
            <p class="now-muted">Sed ut perspiciais unde omnish iste natus error sit voluptatemaccusantium.</p>
            <div class="now-week">
                <article>
                    <img class="now-cover" src="{{ template_asset('img/now/week-1.png') }}" alt="Host recording at a yellow desk">
                    <img class="now-wave" src="{{ template_asset('img/now/wave.png') }}" alt="">
                    <h3>Because ownership osn’t the goal of love, but sincerity is.</h3>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard…</p>
                </article>
                <article>
                    <img class="now-cover" src="{{ template_asset('img/now/week-2.png') }}" alt="Two people at a studio microphone">
                    <img class="now-wave" src="{{ template_asset('img/now/wave.png') }}" alt="">
                    <h3>Thank You, it was a beautiful ride with You.</h3>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard…</p>
                </article>
                <article>
                    <img class="now-cover" src="{{ template_asset('img/now/week-3.png') }}" alt="Host speaking into a round microphone">
                    <img class="now-wave" src="{{ template_asset('img/now/wave.png') }}" alt="">
                    <h3>Dating app: I know it’s virtual, But it’s also real.</h3>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard…</p>
                </article>
            </div>
            <div class="now-center"><a class="now-btn now-navy" href="{{ site_url() }}episodes">Explore more</a></div>
        </div>
    </section>

    <section class="now-block">
        <div class="now-wrap">
            <h2 style="text-align:center">Our Latest Episodes</h2>
            <div class="now-eps">
                <article><img src="{{ template_asset('img/now/ep-1.png') }}" alt=""><h3>What The Best Money Pros Do (And You Should Too)</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-2.png') }}" alt=""><h3>How to Explain Metavetse To A Five-Year-Old</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-3.png') }}" alt=""><h3>Don’t Make This Silly Mistake With You Branding.</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-4.png') }}" alt=""><h3>Why You Should Forget About Imporoving Your&gt;..</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-5.png') }}" alt=""><h3>The Intermediate Guide to Personality</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-6.png') }}" alt=""><h3>How to Win Big IIn The Finance Industey.</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-7.png') }}" alt=""><h3>4 Lessons From People Who TRetired In Their 30s.</h3><small>21 Nov 2022</small></article>
                <article><img src="{{ template_asset('img/now/ep-8.png') }}" alt=""><h3>What The Best Money Pros Do(and You Should Too</h3><small>21 Nov 2022</small></article>
            </div>
            <div class="now-center"><a class="now-btn now-navy" href="{{ site_url() }}episodes">All Episodes</a></div>
        </div>
    </section>

    <section class="now-block">
        <div class="now-wrap now-reg">
            <div>
                <h2>Regiater To Listen To You Favorite Podcast.</h2>
                <p class="now-muted">Sed Ut Perspiciatis unde omnis iste natus error sit voluptatem we denounce with righteous indignation and dislike men who are so beguiled and demoralized</p>
                <div class="now-stats">
                    <div><strong>2K+</strong><span>Podcasts</span></div>
                    <div><strong>10K+</strong><span>Actice Users</span></div>
                    <div><strong>190K+</strong><span>Podcasters</span></div>
                </div>
            </div>
            <img class="now-studio" src="{{ template_asset('img/now/studio.png') }}" alt="Host in a yellow sweater at a studio microphone">
        </div>
    </section>

    <section class="now-block now-plans" id="pricing">
        <div class="now-wrap">
            <h2>Flexible Pricing Plans That Suits With Your Needs</h2>
            <p class="now-muted">Monthly Plans Offers Lower Price</p>
            <input class="now-price-input" id="now-weekly" type="radio" name="now-plan" checked>
            <input class="now-price-input" id="now-monthly" type="radio" name="now-plan">
            <div class="now-switch">
                <label for="now-weekly">Weekly</label>
                <label for="now-monthly">Monthly</label>
            </div>
            <div class="now-set now-set-weekly">
                <article class="now-card"><span class="now-pill">Basic Plan</span><p class="now-amount"><span>$</span>80</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Premium Plan</span><p class="now-amount"><span>$</span>120</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, eddition to the basic, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Popular</span><p class="now-amount"><span>$</span>260</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
            </div>
            <div class="now-set now-set-monthly">
                <article class="now-card"><span class="now-pill">Basic Plan</span><p class="now-amount"><span>$</span>80</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Premium Plan</span><p class="now-amount"><span>$</span>120</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, eddition to the basic, You buy a subscriiption of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Popular</span><p class="now-amount"><span>$</span>260</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
            </div>
        </div>
    </section>

    <section class="now-update now-on-navy">
        <div class="now-wrap now-update-stage">
            <img class="now-face now-face-1" src="{{ template_asset('img/now/face-1.png') }}" alt="">
            <img class="now-face now-face-2" src="{{ template_asset('img/now/face-2.png') }}" alt="">
            <img class="now-face now-face-3" src="{{ template_asset('img/now/face-3.png') }}" alt="">
            <img class="now-face now-face-4" src="{{ template_asset('img/now/face-4.png') }}" alt="">
            <img class="now-face now-face-5" src="{{ template_asset('img/now/face-5.png') }}" alt="">
            <img class="now-face now-face-6" src="{{ template_asset('img/now/face-6.png') }}" alt="">
            <img class="now-face now-face-7" src="{{ template_asset('img/now/face-7.png') }}" alt="">
            <div class="now-update-copy">
                <h2>New episodes Will always Updated regularly</h2>
                <p>Waste of resources our competitors are juping the shark for to be inspired is to something else.</p>
                <form class="now-mail" action="{{ site_url() }}" method="get">
                    <input type="email" name="email" placeholder="Enter your email address" aria-label="Email">
                    <button class="now-btn now-navy" type="submit">Contact Now</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="now-footer">
        <div class="now-wrap now-footer-grid">
            <div>
                <a class="now-brand" href="{{ site_url() }}"><span class="now-mark">)))</span> NOWDKIES</a>
                <p>This text is set by default and is suitable for edit in real time.</p>
                <div class="now-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.2 3.2 0 0 0 12 9.3c0 .3 0 .5.1.7-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.4 2.7-.5 0-1-.2-1.5-.4v.1c0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.5 6.5 0 0 1 4 17.6 9.1 9.1 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.9z"/></svg></a>
                    <a href="https://youtube.com/" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23 12.2s0-3.2-.4-4.6c-.2-.9-.9-1.6-1.8-1.8C19.2 5.4 12 5.4 12 5.4s-7.2 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 9 1 12.2 1 12.2s0 3.2.4 4.6c.2.9.9 1.6 1.8 1.8 1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.4.4-4.6.4-4.6zM9.8 15.5v-6.6l6.2 3.3-6.2 3.3z"/></svg></a>
                    <a href="https://instagram.com/" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7.4A4.6 4.6 0 1 0 16.6 12 4.6 4.6 0 0 0 12 7.4zm0 7.6A3 3 0 1 1 15 12a3 3 0 0 1-3 3zm5.8-8.9a1.1 1.1 0 1 1-1.1-1.1 1.1 1.1 0 0 1 1.1 1.1zM21 8.3a6.3 6.3 0 0 0-1.7-4.5A6.3 6.3 0 0 0 14.8 2H9.2A6.3 6.3 0 0 0 4.7 3.8 6.3 6.3 0 0 0 3 8.3v5.6a6.3 6.3 0 0 0 1.7 4.5A6.3 6.3 0 0 0 9.2 22h5.6a6.3 6.3 0 0 0 4.5-1.7A6.3 6.3 0 0 0 21 13.9zM19.2 16a3.6 3.6 0 0 1-2 2 3.6 3.6 0 0 1-2.4.6H9.2a3.6 3.6 0 0 1-2.4-.6 3.6 3.6 0 0 1-2-2 3.6 3.6 0 0 1-.6-2.4V8.3a3.6 3.6 0 0 1 .6-2.4 3.6 3.6 0 0 1 2-2A3.6 3.6 0 0 1 9.2 3.3h5.6a3.6 3.6 0 0 1 2.4.6 3.6 3.6 0 0 1 2 2 3.6 3.6 0 0 1 .6 2.4z"/></svg></a>
                </div>
            </div>
            <div><h3>What We Do</h3><ul><li><a class="now-foot-link" href="{{ site_url() }}">Web Design</a></li><li><a class="now-foot-link" href="{{ site_url() }}">App Design</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Social Media Manage</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Market Analysis Project</a></li></ul></div>
            <div><h3>Company</h3><ul><li><a class="now-foot-link" href="{{ site_url() }}">About Us</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Career</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Team</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Become Investor</a></li></ul></div>
            <div><h3>Support</h3><ul><li><a class="now-foot-link" href="{{ site_url() }}">FAQ</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Policy</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Business</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Services</a></li></ul></div>
            <div><h3>Contact</h3><ul><li><a class="now-foot-link" href="{{ site_url() }}">WhatsApp</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Support 24</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Call Us</a></li><li><a class="now-foot-link" href="{{ site_url() }}">Questions</a></li></ul></div>
        </div>
        <div class="now-wrap now-legal">
            <p>© All Rights Reserved. Your Website Design</p>
            <p>Website Builder by Microweber</p>
        </div>
    </footer>
</div>
</div>
@endsection
