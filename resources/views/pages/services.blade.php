@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shellglow offers classic manicures, gel manicures, pedicures, nail art, fills, and soft gel extensions for Miami Beach clients who want durable, clean finishes.</p>
        <div class="grid-3">
            @foreach([
                ['classic-manicure','Classic Manicure','https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=1600&q=80'],
                ['gel-manicure','Gel Manicure','https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&w=1600&q=80'],
                ['pedicure','Pedicure','https://images.unsplash.com/photo-1632345031435-8727f6897d53?auto=format&fit=crop&w=1600&q=80'],
                ['nail-art','Nail Art','https://images.unsplash.com/photo-1607779097040-26e80aa78e66?auto=format&fit=crop&w=1600&q=80'],
                ['gel-fill','Gel Fill','https://images.unsplash.com/photo-1610992015732-cb2bf055ba79?auto=format&fit=crop&w=1600&q=80'],
                ['soft-gel-extensions','Soft Gel Extensions','https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
