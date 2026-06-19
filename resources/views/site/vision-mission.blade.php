@extends('layouts.site')
@section('title', 'Vision & Mission - Waltham Insurance Brokers Ltd')

@section('content')

{{-- Page Header --}}
<section class="hero-gradient pt-32 pb-16 md:pt-40 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-accent font-semibold mb-2 fade-in">Our Purpose</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 fade-in" style="transition-delay: 0.1s">Vision & Mission</h1>
            <p class="text-gray-200 text-lg fade-in" style="transition-delay: 0.2s">Our guiding principles and aspirations that drive everything we do.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">Vision & Mission</span>
        </nav>
    </div>
</div>

{{-- Vision & Mission --}}
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
            {{-- Vision --}}
            <div class="relative fade-in">
                <div class="bg-gradient-to-br from-primary to-primary-800 rounded-2xl p-8 md:p-10 text-white h-full">
                    <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h2 class="text-3xl font-bold mb-4">Our Vision</h2>
                    <div class="w-16 h-1 bg-accent rounded mb-6"></div>
                    <p class="text-lg text-gray-100 leading-relaxed">
                        To position Insurance Broking in Nigeria as a key element of the financial services.
                    </p>
                </div>
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent/20 rounded-full blur-xl"></div>
            </div>

            {{-- Mission --}}
            <div class="relative fade-in" style="transition-delay: 0.15s">
                <div class="bg-gradient-to-br from-accent to-accent-700 rounded-2xl p-8 md:p-10 text-white h-full">
                    <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h2 class="text-3xl font-bold mb-4">Our Mission</h2>
                    <div class="w-16 h-1 bg-primary rounded mb-6"></div>
                    <p class="text-lg text-gray-100 leading-relaxed">
                        To exceed our clients' expectations by defining, designing and delivering solutions that meet their needs.
                    </p>
                </div>
                <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-primary/20 rounded-full blur-xl"></div>
            </div>
        </div>
    </div>
</section>

@endsection