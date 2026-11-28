@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Taskbond provides foundation manners, medical alert task work, mobility assist training, public access coaching, owner-trainer mentoring, and readiness review days across South Central Wisconsin.</p>
        <div class="grid-3">
            @foreach([
                ['foundation-manners','Foundation Manners','https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1600&q=80'],
                ['medical-alert-tasks','Medical Alert Tasks','https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1600&q=80'],
                ['mobility-assist','Mobility Assist Training','https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?auto=format&fit=crop&w=1600&q=80'],
                ['public-access','Public Access Coaching','https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=80'],
                ['owner-trainer','Owner-Trainer Mentoring','https://images.unsplash.com/photo-1561037404-61cd46aa615b?auto=format&fit=crop&w=1600&q=80'],
                ['readiness-review','Readiness Review Day','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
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
