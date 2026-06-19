@extends('layouts.site')
@section('title', 'Management Profile - Waltham Insurance Brokers Ltd')

@section('content')

{{-- Page Header --}}
<section class="hero-gradient pt-32 pb-16 md:pt-40 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-accent font-semibold mb-2 fade-in">Our Team</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 fade-in" style="transition-delay: 0.1s">Management Profile</h1>
            <p class="text-gray-200 text-lg fade-in" style="transition-delay: 0.2s">Experienced professionals driving excellence at Waltham Insurance Brokers.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">Management Profile</span>
        </nav>
    </div>
</div>

{{-- Management Profiles --}}
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- Profile 1: Abubakar Aminu Sani --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden fade-in">
            <div class="md:flex">
                <div class="md:w-64 bg-gradient-to-br from-primary to-primary-700 p-6 flex flex-col items-center justify-center text-center flex-shrink-0">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3">
                        <span class="text-2xl font-bold text-white">AS</span>
                    </div>
                    <h3 class="text-white font-bold text-lg">Abubakar Aminu Sani</h3>
                    <p class="text-accent text-sm font-medium mt-1">CEO</p>
                </div>
                <div class="p-6 md:p-8">
                    <div class="text-gray-600 text-sm leading-relaxed space-y-3">
                        <p>With over a decade of experience in business development, monitoring & evaluation in public and private sector organizations, Abubakar Sani was the Business Director Northern region at Royal Exchange Insurance Plc. This position required him to develop and implement the business development strategy of the firm.</p>
                        <p>Prior to his new role as the Managing Director/Chief Operating Officer at Harusons International Limited, he was the Business Development and Relationship Officer at the Kaduna Electricity Distribution Company Limited, Sokoto Area Office. In this role he was responsible for overseeing customer enumeration & classification; meeting cash collection targets of the company; implementing strategies to ensure effective energy management and complete coordination of all activities in Sokoto and Zamfara States (i.e. Marketing & Sales, Technical, Metering, Finance and administration).</p>
                        <p>He has served in the past at Royal Exchange Plc, as Kano Branch Manager as well as in the Oil & Gas Unit, National Planning Commission as a Monitoring & Evaluation Expert, Galaxy Backbone Ltd as a Network Specialist.</p>
                        <p>Abubakar Sani holds an M.Sc. in Information Technology for Management from Coventry University, United Kingdom, and a B.Sc. in Sociology from Bayero University Kano. He holds a Professional Certificate in Islamic Banking & Finance from the International Islamic Institute of Banking & Finance, Bayero University Kano, and the Oil & Gas Certificate from Oil & Gas Skills Ltd, Downstream Energy & Risk Management from JLT United Kingdom, amongst others. He is also a member of the Chartered Insurance Institute of Nigeria (CIIN) and NCRIB.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Profile 2: Amina Ahmed Rufa'i --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden fade-in" style="transition-delay: 0.1s">
            <div class="md:flex">
                <div class="md:w-64 bg-gradient-to-br from-accent to-accent-700 p-6 flex flex-col items-center justify-center text-center flex-shrink-0">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3">
                        <span class="text-2xl font-bold text-white">AR</span>
                    </div>
                    <h3 class="text-white font-bold text-lg">Amina Ahmed Rufa'i</h3>
                    <p class="text-primary-100 text-sm font-medium mt-1">Management</p>
                </div>
                <div class="p-6 md:p-8">
                    <div class="text-gray-600 text-sm leading-relaxed space-y-3">
                        <p>Amina has both Bachelor and Master Degree in Business Administration from Bayero University, Kano. She has worked with various organizations: First Bank of Nigeria Plc, Capital Bank International Nigeria Ltd and Royal Exchange Insurance Plc.</p>
                        <p>She is a firm believer in excellence and a natural leader. She had worked for Industrial and General Insurance Plc for six years. She rose through the ladder to the position of Unit Manager with the experience in Finance, Sales and Personnel Management.</p>
                        <p>She has been a financial Consultant for three years with Munoma Nigeria Ltd. She was a General Manager at Prima Solutions Insurance Brokers Limited for over two years. She has attended various training and workshops on marketing and management across Nigeria.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Profile 3: Mohammed Salau --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden fade-in" style="transition-delay: 0.2s">
            <div class="md:flex">
                <div class="md:w-64 bg-gradient-to-br from-primary to-primary-700 p-6 flex flex-col items-center justify-center text-center flex-shrink-0">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3">
                        <span class="text-2xl font-bold text-white">MS</span>
                    </div>
                    <h3 class="text-white font-bold text-lg">Mohammed Salau</h3>
                    <p class="text-accent text-sm font-medium mt-1">Management</p>
                </div>
                <div class="p-6 md:p-8">
                    <div class="text-gray-600 text-sm leading-relaxed">
                        <p>Mohammed is a graduate from Ahmadu Bello University, Zaria. He has worked with different underwriting firms including Nigerian-French Insurance and Cornerstone Insurance.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Profile 4: Abdul Bichi --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden fade-in" style="transition-delay: 0.3s">
            <div class="md:flex">
                <div class="md:w-64 bg-gradient-to-br from-accent to-accent-700 p-6 flex flex-col items-center justify-center text-center flex-shrink-0">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3">
                        <span class="text-2xl font-bold text-white">AB</span>
                    </div>
                    <h3 class="text-white font-bold text-lg">Abdul Bichi</h3>
                    <p class="text-primary-100 text-sm font-medium mt-1">Management</p>
                </div>
                <div class="p-6 md:p-8">
                    <div class="text-gray-600 text-sm leading-relaxed space-y-3">
                        <p>Abdullahi Halilu Bichi holds a B.sc, Business Administration from East London University, England. He started his insurance career from FIN Insurance Ltd, Abuja, where he served as an Underwriter/Marketing staff. He later moved to Royal Exchange Prudential Life as Head of Underwriting Department. Abdullahi has over the years attended numerous trainings and workshops on Insurance marketing.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Profile 5: Mohammed T. Jimah --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden fade-in" style="transition-delay: 0.4s">
            <div class="md:flex">
                <div class="md:w-64 bg-gradient-to-br from-primary to-primary-700 p-6 flex flex-col items-center justify-center text-center flex-shrink-0">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3">
                        <span class="text-2xl font-bold text-white">MJ</span>
                    </div>
                    <h3 class="text-white font-bold text-lg">Mohammed T. Jimah</h3>
                    <p class="text-accent text-sm font-medium mt-1">Management</p>
                </div>
                <div class="p-6 md:p-8">
                    <div class="text-gray-600 text-sm leading-relaxed space-y-3">
                        <p>Mohammed is a graduate of Engineering Physics from Obafemi Awolowo University, Ile – Ife, Osun. He started his Insurance professional career with SAHAB Insurance Brokers in charge of Northern Region and later moved to Glanville & Enthoven Insurance Brokers as Manager of Abuja Branch. In 2008, he got an offer from Royal Exchange to head their Life Insurance Department and later rose to the position of senior manager before he moved to Staco Insurance PLC and later Waltham Insurance Brokers Ltd.</p>
                        <p>Jimah is a member Chartered Insurance Institute of Nigeria (CIIN).</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection