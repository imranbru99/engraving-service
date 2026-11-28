@extends('layouts.app')

@section('title', 'Etchmark Engraving')
@section('meta_description', 'Twin Cities laser and rotary engraving with spelling proofs, material notes, and ERP-tracked rush slots — nameplates and gifts that read right the first time.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Etchmark<br>Engraving</h1>
        <p>Twin Cities laser and rotary engraving with spelling proofs, material notes, and ERP-tracked rush slots — nameplates and gifts that read right the first time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an engraving quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse engraving services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Etchmark offers laser metal engraving, acrylic awards, wood signs, glass etching, industrial nameplates, and corporate gift runs across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['laser-metal','Laser Metal','Proofed tags on stainless and brass.','https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?auto=format&fit=crop&w=1600&q=80'],
                ['acrylic-awards','Acrylic Awards','Name lists locked before laser time.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1600&q=80'],
                ['industrial-nameplates','Nameplates','Asset plates with blank stock tracking.','https://images.pexels.com/photos/1094767/pexels-photo-1094767.jpeg?auto=compress&cs=tinysrgb&w=1600'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Twin Cities teams book Etchmark</h2>
        <p class="lede">Engraving stress drops when fonts, depths, and name lists live on one job — not sticky notes on the laser.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Proofed text</h3>
                <p>Spelling and layout close before the beam runs.</p>
            </div>
            <div class="panel">
                <h3>Material-matched depth</h3>
                <p>Metal, acrylic, wood, and glass get logged settings.</p>
            </div>
            <div class="panel">
                <h3>ERP-run rush slots</h3>
                <p>Quotes, proofs, and pickup windows share one ticket.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Etchmark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Open jobs</div>
                    <div class="metric"><strong>$52k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Rush holds</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
