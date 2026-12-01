@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Emberdrill offers Fire Training Admissions, Fire Science Degree Tracks, Live Burn Training Labs, NFPA Certification Desk, Campus Housing & Registrar, and Continuing Fire Service Education pathways across Phoenix, Glendale, Tempe, Mesa, Scottsdale & Maricopa County.</p>
        <div class="grid-3">
            @foreach([
                ['fire-training-admissions','Fire Training Admissions','https://images.unsplash.com/photo-1577960112166-9fdb376924bf?auto=format&fit=crop&w=1600&q=80'],
                ['fire-science-degree-tracks','Fire Science Degree Tracks','https://images.unsplash.com/photo-1543906962893-b402678cf0ee?auto=format&fit=crop&w=1600&q=80'],
                ['live-burn-training-labs','Live Burn Training Labs','https://images.unsplash.com/photo-1587732905352-7cfc4e11f9e3?auto=format&fit=crop&w=1600&q=80'],
                ['nfpa-certification-desk','NFPA Certification Desk','https://images.unsplash.com/photo-1508511450084-9c7ac4b06c43?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1519455332-4a2e3a2d0d23?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-fire-service-education','Continuing Fire Service Education','https://images.unsplash.com/photo-1554949935-8ef5e62b63e8?auto=format&fit=crop&w=1600&q=80'],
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
