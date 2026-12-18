@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap">
<style>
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
    .now-header { background: #181E4E; }
    .now-bar { display: flex; align-items: center; justify-content: space-between; gap: 18px; min-height: 74px; }
    .now-brand { display: flex; align-items: center; gap: 8px; font-size: 18px; }
    .now-mark { width: 28px; height: 28px; border-radius: 50%; background: #61efb3; color: #181E4E; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
    .now-nav { display: flex; gap: 22px; margin: 0; padding: 0; list-style: none; }
    .now-nav a { color: #fff; font-size: 14px; }
    .now-btn { display: inline-block; padding: 10px 18px; border-radius: 4px; font-size: 14px; font-weight: 500; }
    .now-hero { background: #181E4E; padding: 36px 0 0; position: relative; }
    .now-hero-grid { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 28px; align-items: center; }
    .now-hero h1 { margin: 0 0 16px; color: #fff; font-size: 46px; line-height: 1.15; font-weight: 700; }
    .now-hero p { color: #fff; max-width: 520px; line-height: 1.6; }
    .now-hero-actions { display: flex; gap: 12px; margin-top: 26px; }
    .now-hero-photo { position: relative; }
    .now-hero-photo img.now-host { width: 100%; height: auto; display: block; }
    .now-player { display: block; width: min(280px, 80%); margin: -28px auto 0; position: relative; z-index: 2; }
    .now-bars { display: block; width: 100%; height: 92px; object-fit: cover; mix-blend-mode: screen; margin-top: 10px; }
    .now-logos { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; align-items: center; padding: 28px 0 10px; background: #fff; }
    .now-logos img { max-width: 150px; width: 100%; height: 42px; object-fit: contain; margin: 0 auto; display: block; }
    .now-block { padding: 64px 0 20px; }
    .now-block h2 { margin: 0 0 10px; font-size: 36px; font-weight: 700; }
    .now-muted { color: #737272; }
    .now-page p.now-muted { color: #737272; }
    .now-week { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; margin-top: 28px; }
    .now-week article { border: 2px solid #181E4E; padding: 10px 10px 18px; }
    .now-week img.now-cover, .now-eps img { width: 100%; height: 190px; object-fit: cover; display: block; }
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
    .now-card { border: 1px solid #181E4E; padding: 22px 18px 26px; }
    .now-pill { display: inline-block; background: #181E4E; color: #fff; font-size: 12px; padding: 4px 10px; }
    .now-card .now-amount { margin: 14px 0 0; font-size: 40px; font-weight: 700; text-align: center; }
    .now-card .now-per, .now-card .now-blurb { text-align: center; color: #737272; }
    .now-page .now-card .now-per, .now-page .now-card .now-blurb { color: #737272; }
    .now-card ul { margin: 16px 0 0; padding: 0; list-style: none; }
    .now-card li { margin: 10px 0; color: #181E4E; }
    .now-update { background: #181E4E; padding: 70px 0; position: relative; overflow: hidden; }
    .now-update h2 { color: #fff; text-align: center; font-size: 32px; }
    .now-update p { color: #fff; text-align: center; }
    .now-faces { display: flex; justify-content: center; gap: 18px; margin-bottom: 18px; }
    .now-faces img { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; }
    .now-mail { display: flex; justify-content: center; gap: 0; max-width: 460px; margin: 22px auto 0; }
    .now-mail input { flex: 1; border: 0; padding: 12px 14px; color: #181E4E; }
    .now-footer { background: #10142b; color: #fff; padding: 48px 0 18px; }
    .now-footer-grid { display: grid; grid-template-columns: 1.4fr repeat(4, 1fr); gap: 18px; }
    .now-footer h3, .now-footer p, .now-footer a, .now-footer li { color: #fff; }
    .now-footer h3 { font-size: 16px; margin: 0 0 12px; }
    .now-footer ul { list-style: none; margin: 0; padding: 0; }
    .now-footer li { margin: 8px 0; font-size: 14px; }
    .now-legal { display: flex; justify-content: space-between; gap: 12px; margin-top: 28px; padding-top: 14px; font-size: 12px; }
    .now-page .now-legal p, .now-page .now-legal a { color: #c9c9d4; font-size: 12px; }
    @media (max-width: 900px) {
        .now-hero-grid, .now-week, .now-eps, .now-reg, .now-set, .now-footer-grid, .now-logos { grid-template-columns: 1fr 1fr; }
        #now-weekly:checked ~ .now-set-weekly, #now-monthly:checked ~ .now-set-monthly { grid-template-columns: 1fr; }
        .now-hero h1 { font-size: 34px; }
        .now-bar, .now-legal { display: grid; }
    }
</style>
@endsection

@section('content')
<div class="now-page">
    <header class="now-header now-on-navy">
        <div class="now-wrap now-bar">
            <a class="now-brand" href="{{ site_url() }}"><span class="now-mark">)))</span> NOWDKIES</a>
            <ul class="now-nav">
                <li><a href="{{ site_url() }}">Home</a></li>
                <li><a href="{{ site_url() }}episodes">Episodes</a></li>
                <li><a href="{{ site_url() }}#platform">Platform</a></li>
                <li><a href="{{ site_url() }}#pricing">Pricing</a></li>
            </ul>
            <a class="now-btn now-green" href="{{ site_url() }}episodes">Start Listening</a>
        </div>
    </header>

    <section class="now-hero now-on-navy">
        <div class="now-wrap now-hero-grid">
            <div>
                <h1>A Podcast To Discuss All Things Related To The Workplace.</h1>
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
                <article class="now-card"><span class="now-pill">Basic Plan</span><p class="now-amount">$24</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Premium Plan</span><p class="now-amount">$24</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, eddition to the basic, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Popular</span><p class="now-amount">$100</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
            </div>
            <div class="now-set now-set-monthly">
                <article class="now-card"><span class="now-pill">Basic Plan</span><p class="now-amount">$80</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption to use the basic feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Premium Plan</span><p class="now-amount">$120</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, eddition to the basic, You buy a subscriiption of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
                <article class="now-card"><span class="now-pill">Popular</span><p class="now-amount">$260</p><p class="now-per">Per Month</p><p class="now-blurb">In This Case, You buy a subscriiption feutuers of The padio.</p><ul><li>Listen Padio Podcasts</li><li>Cusomer</li><li>Listen Premium Podcasts</li><li>Publish Podcasts</li></ul></article>
            </div>
        </div>
    </section>

    <section class="now-update now-on-navy">
        <div class="now-wrap">
            <div class="now-faces">
                <img src="{{ template_asset('img/now/face-1.png') }}" alt="">
                <img src="{{ template_asset('img/now/face-2.png') }}" alt="">
                <img src="{{ template_asset('img/now/face-3.png') }}" alt="">
                <img src="{{ template_asset('img/now/face-4.png') }}" alt="">
                <img src="{{ template_asset('img/now/face-5.png') }}" alt="">
                <img src="{{ template_asset('img/now/face-6.png') }}" alt="">
                <img src="{{ template_asset('img/now/face-7.png') }}" alt="">
            </div>
            <h2>New episodes Will always Updated regularly</h2>
            <p>Waste of resources our competitors are juping the shark for to be inspired is to something else.</p>
            <form class="now-mail" action="{{ site_url() }}" method="get">
                <input type="email" name="email" placeholder="Enter your email address" aria-label="Email">
                <button class="now-btn now-navy" type="submit">Contact Now</button>
            </form>
        </div>
    </section>

    <footer class="now-footer">
        <div class="now-wrap now-footer-grid">
            <div>
                <a class="now-brand" href="{{ site_url() }}"><span class="now-mark">)))</span> NOWDKIES</a>
                <p>This text is set by default and is suitable for edit in real time.</p>
            </div>
            <div><h3>What We Do</h3><ul><li>Web Design</li><li>App Design</li><li>Social Media Manage</li><li>Market Analysis Project</li></ul></div>
            <div><h3>Company</h3><ul><li>About Us</li><li>Career</li><li>Team</li><li>Become Investor</li></ul></div>
            <div><h3>Support</h3><ul><li>FAQ</li><li>Policy</li><li>Business</li><li>Services</li></ul></div>
            <div><h3>Contact</h3><ul><li>WhatsApp</li><li>Support 24</li><li>Call Us</li><li>Questions</li></ul></div>
        </div>
        <div class="now-wrap now-legal">
            <p>© All Rights Reserved. Your Website Design</p>
            <p>Website Builder by Microweber</p>
        </div>
    </footer>
</div>
@endsection
