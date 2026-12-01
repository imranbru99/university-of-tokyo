@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tokyospan offers Global Skills Diagnostic, Interdisciplinary Coaching, Policy Review Block, Collaboration Lab Studio, Pacific Research Cohort, and Director Progress Review across Seattle, Bellevue, Tacoma, Redmond & Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['global-skills-diagnostic','Global Skills Diagnostic','https://images.unsplash.com/photo-1540959733332-eab4de83b42e?auto=format&fit=crop&w=1600&q=80'],
                ['interdisciplinary-coaching','Interdisciplinary Coaching','https://images.unsplash.com/photo-1497366754035-f20096839501?auto=format&fit=crop&w=1600&q=80'],
                ['policy-review-block','Policy Review Block','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['collaboration-lab-studio','Collaboration Lab Studio','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['pacific-research-cohort','Pacific Research Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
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
