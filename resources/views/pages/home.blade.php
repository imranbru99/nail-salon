@extends('layouts.app')

@section('title', 'Shellglow Nails')
@section('meta_description', 'Miami Beach manicures, pedicures, and gel art with sterilization logs and shade notes on every ticket — humidity-ready finishes, not rushed chips.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shellglow<br>Nails</h1>
        <p>Miami Beach manicures, pedicures, and gel art with sterilization logs and shade notes on every ticket — humidity-ready finishes, not rushed chips.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a nail appointment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View nail services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shellglow offers classic manicures, gel manicures, pedicures, nail art, fills, and soft gel extensions for Miami Beach clients who want durable, clean finishes.</p>
        <div class="grid-3">
            @foreach([
                ['gel-manicure','Gel Manicure','Shade-logged gels built for humidity.','https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=1600&q=80'],
                ['pedicure','Pedicure','Paced foot care with lasting finish.','https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&w=1600&q=80'],
                ['nail-art','Nail Art','Custom art with real booking time.','https://images.unsplash.com/photo-1632345031435-8727f6897d53?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Miami Beach chooses Shellglow</h2>
        <p class="lede">Technicians who treat sterilization, shade memory, and cure times as non-negotiable — tracked in one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shade memory</h3>
                <p>Gel and art notes stay on your profile for matching fills.</p>
            </div>
            <div class="panel">
                <h3>Clean tools</h3>
                <p>Sterilization routines are part of the floor culture, not a poster.</p>
            </div>
            <div class="panel">
                <h3>Honest timing</h3>
                <p>Art and gel get real minutes — the book is paced for quality.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shellglow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Open tickets</div>
                    <div class="metric"><strong>$52k</strong> Month book</div>
                    <div class="metric"><strong>340</strong> Polish SKUs</div>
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
