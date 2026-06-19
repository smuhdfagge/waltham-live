@extends('layouts.site')
@section('title', 'About Us - Waltham Insurance Brokers Ltd')

@section('content')

{{-- Page Header --}}
<section class="hero-gradient pt-32 pb-16 md:pt-40 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-accent font-semibold mb-2 fade-in">About Us</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 fade-in" style="transition-delay: 0.1s">Our Story & Heritage</h1>
            <p class="text-gray-200 text-lg fade-in" style="transition-delay: 0.2s">Learn about our history, values, and commitment to excellence in insurance broking.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">About Us</span>
        </nav>
    </div>
</div>

{{-- Introduction --}}
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="slide-left">
                <p class="section-subtitle">Introduction</p>
                <h2 class="section-title">Welcome to our Business World</h2>
                <div class="section-divider"></div>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Waltham Insurance Brokers Ltd has remained in the forefront of providing innovative collaborative solutions to various strategic sectors of the Nigerian economy. Our industry specialty services range from Personal and Private Wealth Management to Commerce and Heavy Industries.
                </p>
                <p class="text-gray-600 leading-relaxed mb-4">
                    IBN has since 1991 grown to a fully integrated risk management and insurance broking firm and ranks one of the top amongst the most respected broking firms in the country. We have historical experience of Nigeria; understand its present business dynamics and our experience positions us to help our clients make the right decisions to face the future.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    With a rich-mix of experience blended with innovative response to the ever-changing operating environment, Waltham has continued to successfully help its clients to efficiently manage their risks.
                </p>
            </div>
            <div class="slide-right">
                <div class="bg-gradient-to-br from-primary to-primary-800 rounded-2xl p-8 text-white">
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">Licensed & Registered</h4>
                                <p class="text-sm text-gray-200">Fully licensed by the National Insurance Commission</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">NCRIB Member</h4>
                                <p class="text-sm text-gray-200">Member of the Nigerian Council of Registered Insurance Brokers</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">Innovative Solutions</h4>
                                <p class="text-sm text-gray-200">Innovative collaborative solutions to various strategic sectors</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">National Reach</h4>
                                <p class="text-sm text-gray-200">Services for local and international customers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- History --}}
<section class="py-16 md:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12 fade-in">
                <p class="section-subtitle">Our Journey</p>
                <h2 class="section-title">History of the Company</h2>
                <div class="section-divider mx-auto"></div>
            </div>
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-primary fade-in">
                    <p class="text-gray-600 leading-relaxed">
                        In 1990 Waltham Insurance Brokers Ltd was incorporated with registration Number 410208.
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-accent fade-in" style="transition-delay: 0.1s">
                    <p class="text-gray-600 leading-relaxed">
                        The firm is fully licensed by the National Insurance Commission and a member of the Nigerian Council of Registered Insurance Brokers.
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-primary fade-in" style="transition-delay: 0.2s">
                    <p class="text-gray-600 leading-relaxed">
                        Waltham Insurance Brokers Ltd has remained in the forefront of providing innovative collaborative solutions to various strategic sectors of the Nigerian economy. Our industry specialty services range from Personal and Private Wealth Management to Commerce and Heavy Industries.
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-accent fade-in" style="transition-delay: 0.3s">
                    <p class="text-gray-600 leading-relaxed">
                        IBN has since 1991 grown to a fully integrated risk management and insurance broking firm and ranks one of the top amongst the most respected broking firms in the country. We have historical experience of Nigeria; understand its present business dynamics and our experience positions us to help our clients make the right decisions to face the future.
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-primary fade-in" style="transition-delay: 0.4s">
                    <p class="text-gray-600 leading-relaxed">
                        With a rich-mix of experience blended with innovative response to the ever-changing operating environment, Waltham has continued to successfully help its clients to efficiently manage their risks.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection