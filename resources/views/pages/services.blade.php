@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cedarflare provides allergy consults, skin and blood testing, allergen immunotherapy, asthma-allergy coordination, food allergy education, and flare action planning across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['allergy-consult','Allergy Consult','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['skin-testing','Skin Testing','https://images.unsplash.com/photo-1581595220892-b24562b8b30b?auto=format&fit=crop&w=1600&q=80'],
                ['blood-panel','Blood Allergy Panel','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['immunotherapy','Allergen Immunotherapy','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['asthma-allergy-coord','Asthma-Allergy Coordination','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
                ['food-allergy-education','Food Allergy Education','https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1600&q=80'],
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
