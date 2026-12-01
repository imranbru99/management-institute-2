@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mgmtinstcrest offers Leadership Skills Diagnostic, Operations Analytics Coaching, Management Case Study Block, Federal St Study Lab, Executive MBA Prep Cohort, and Dean Progress Review across Boston, Cambridge, Brookline, Somerville & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['leadership-skills-diagnostic','Leadership Skills Diagnostic','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['operations-analytics-coaching','Operations Analytics Coaching','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['management-case-study-block','Management Case Study Block','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['federal-st-study-lab','Federal St Study Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['executive-mba-prep-cohort','Executive MBA Prep Cohort','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
