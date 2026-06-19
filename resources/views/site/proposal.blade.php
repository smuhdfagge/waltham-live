@extends('layouts.site')
@section('title', 'Proposal for Insurance - Waltham Insurance Brokers Ltd')

@section('content')

{{-- Page Header --}}
<section class="hero-gradient pt-32 pb-16 md:pt-40 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-accent font-semibold mb-2 fade-in">Our Proposal</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 fade-in" style="transition-delay: 0.1s">Proposal for Your Insurances</h1>
            <p class="text-gray-200 text-lg fade-in" style="transition-delay: 0.2s">Our professional approach to managing your insurance needs.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">Proposal for Insurance</span>
        </nav>
    </div>
</div>

{{-- Proposal Content --}}
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-6">

            <div class="bg-gray-50 rounded-xl p-6 md:p-8 border-l-4 border-primary fade-in">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Changing circumstances and requirements have led to new attitudes and methods of dealing with risks. Accordingly, in the context of your organization it is necessary to obtain correct underwriting data as well as a proper description of your various operations.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 md:p-8 border-l-4 border-accent fade-in" style="transition-delay: 0.1s">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Imbued with a high sense of professionalism and objectivity, our capabilities in insurance broking are founded upon our expertise in handling various classes of insurance, our in-depth knowledge of the market and the ascertained insurance requirements of our diver's clients.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 md:p-8 border-l-4 border-primary fade-in" style="transition-delay: 0.2s">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <p class="text-gray-600 leading-relaxed">We turn the challenges of our clients into innovative, creative and practical solutions through our commitment to developing a thorough knowledge and understanding of the insurance business risks to which our clients are exposed and provide them with specific, services tailored to their respective needs.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 md:p-8 border-l-4 border-accent fade-in" style="transition-delay: 0.3s">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Given our knowledge of the insurance market, we are in a position to negotiate wider coverage at the most economic premium cost resulting in substantial savings in your insurance premium.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 md:p-8 border-l-4 border-primary fade-in" style="transition-delay: 0.4s">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <p class="text-gray-600 leading-relaxed">We possess the requisite professional expertise for handling all classes of insurance, but we would like to comment briefly on the following insurance's which we have been duly authorized to handle and in respect of which we provide FREE advice objectivity given for the protection of your organization's ASSETS and PERSONNEL.</p>
                </div>
            </div>

        </div>

        <div class="mt-10 text-center fade-in">
            <a href="{{ route('services') }}" class="btn-primary">
                View Our Services
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection