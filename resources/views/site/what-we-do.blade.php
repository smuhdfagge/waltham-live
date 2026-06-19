@extends('layouts.site')
@section('title', 'What We Do - Waltham Insurance Brokers Ltd')

@section('content')

{{-- Page Header --}}
<section class="hero-gradient pt-32 pb-16 md:pt-40 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-accent font-semibold mb-2 fade-in">Our Expertise</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 fade-in" style="transition-delay: 0.1s">What We Do</h1>
            <p class="text-gray-200 text-lg fade-in" style="transition-delay: 0.2s">Creating value for our clients through expert risk management and advisory.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">What We Do</span>
        </nav>
    </div>
</div>

{{-- Content --}}
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
            {{-- Main Content --}}
            <div class="lg:col-span-3">
                <div class="fade-in">
                    <h2 class="section-title">Creating Value for Our Clients</h2>
                    <div class="section-divider"></div>
                    <div class="prose max-w-none text-gray-600 leading-relaxed space-y-4">
                        <p>
                            At Waltham Insurance Brokers Limited we have a culture of creating value for our clients. Waltham has a team of experts with deep knowledge in managing and advising on risks. In the past 30 years, Waltham's pedigree is associated with providing innovative risks solutions to a cross section of consumer segment.
                        </p>
                        <p>
                            Our client-centric and data driven approach enhances our processes in developing best in class risk solutions.
                        </p>
                        <p>
                            The ownership structure of the company is well positioned to provide excellent services to our local and international customers.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-primary-50 rounded-2xl p-6 fade-in" style="transition-delay: 0.1s">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="font-bold text-primary text-lg">Client-Centric Approach</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">Our client-centric and data driven approach enhances our processes in developing best in class risk solutions.</p>
                </div>

                <div class="bg-accent-50 rounded-2xl p-6 fade-in" style="transition-delay: 0.2s">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="font-bold text-accent-700 text-lg">Data-Driven Processes</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">In the past 30 years, Waltham's pedigree is associated with providing innovative risks solutions to a cross section of consumer segment.</p>
                </div>

                <div class="bg-primary-50 rounded-2xl p-6 fade-in" style="transition-delay: 0.3s">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-bold text-primary text-lg">Industry Experience</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">The ownership structure of the company is well positioned to provide excellent services to our local and international customers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection