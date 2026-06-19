@extends('layouts.site')
@section('title', 'Board of Directors - Waltham Insurance Brokers Ltd')

@section('content')

{{-- Page Header --}}
<section class="hero-gradient pt-32 pb-16 md:pt-40 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-accent font-semibold mb-2 fade-in">Leadership</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 fade-in" style="transition-delay: 0.1s">Our Board of Directors</h1>
            <p class="text-gray-200 text-lg fade-in" style="transition-delay: 0.2s">Meet the distinguished leaders guiding Waltham Insurance Brokers Ltd.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">Board of Directors</span>
        </nav>
    </div>
</div>

{{-- Directors --}}
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 fade-in">
            <p class="section-subtitle">Our Leadership</p>
            <h2 class="section-title">Board of Directors</h2>
            <div class="section-divider mx-auto"></div>
        </div>

        @php
            $directors = [
                ['name' => 'Alhaji Bashir Ahmed', 'title' => 'Chairman, Board of Directors', 'initials' => 'BA'],
                ['name' => 'Abubakar Aminu Sani', 'title' => 'Director', 'initials' => 'AS'],
                ['name' => 'Adedapo Samson Sesan', 'title' => 'Director', 'initials' => 'AS'],
                ['name' => 'Nze R.A Odinigweh', 'title' => 'Director', 'initials' => 'NO'],
                ['name' => 'Amina Ahmed Rufai', 'title' => 'Company Secretary', 'initials' => 'AR'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($directors as $index => $director)
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 fade-in" style="transition-delay: {{ $index * 0.1 }}s">
                    <div class="bg-gradient-to-br from-primary to-primary-700 p-6 text-center">
                        <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-2xl font-bold text-white">{{ $director['initials'] }}</span>
                        </div>
                    </div>
                    <div class="p-5 text-center">
                        <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $director['name'] }}</h3>
                        <p class="text-accent text-sm font-medium">{{ $director['title'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection