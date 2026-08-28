@extends('frontend.layouts.app')

@section('content')




<section class="relative lg:m-10">

<nav class="navMenu absolute inset-x-4 lg:inset-x-10 top-3 lg:top-6 z-20 flex justify-between items-center">
            <a href="index.html"><img src="assets/images/logo.webp" alt="" class="h-12 lg:h-[60px]"></a>
            <!-- Menu Toggle -->
            <label for="menubrop" class="bartoggle"><i class="iconoir-menu-scale"></i></label>
            <input type="checkbox" id="menubrop" class="hidden">
            <!-- Menu -->
            <ul class="NavMenu">
                <label for="menubrop" class="bartoggle !absolute right-3 top-3"><i class="iconoir-xmark"></i></label>
                <li><a href="{{ route('home') }}">Home</a></li>
  
<li>

    <a href="#">
        Banquet

        <label for="droplist2" class="toggle">
            <i class="iconoir-nav-arrow-down"></i>
        </label>

    </a>

    <input
        type="checkbox"
        id="droplist2"
        class="hidden">

    <ul class="dropdown-1">

        @foreach($banquetPages as $banquet)

            <li>

                <a href="{{ route('banquet.show',$banquet->slug) }}">

                    {{ $banquet->title }}

                </a>

            </li>

        @endforeach

    </ul>

</li>
<li>
    <a href="{{ route('services') }}">
        Services
    </a>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle"
       href="#"
       id="panjikaDropdown"
       role="button"
       data-bs-toggle="dropdown"
       aria-expanded="false">

        Panjika

    </a>

    <ul class="dropdown-menu">

        @foreach($panjikas->where('status',1)->sortBy('serial') as $panjika)

            <li>

                <a class="dropdown-item"
                   href="{{ route('panjika.show',$panjika->slug) }}">

                    {{ $panjika->title }}

                </a>

            </li>

        @endforeach

    </ul>

</li>


    <li>

    <a href="#">
        Catering

        <label for="droplist6" class="toggle">
            <i class="iconoir-nav-arrow-down"></i>
        </label>

    </a>

    <input
        type="checkbox"
        id="droplist6"
        class="hidden">

    <ul class="dropdown-1">

        @foreach($cateringCategories as $category)

            <li>

                <a href="{{ route('frontend.catering.show', $category->slug) }}">

                    {{ $category->title }}

                </a>

            </li>

        @endforeach

    </ul>

</li>


<li>

    <a href="#">
        Photography

        <label for="droplist5" class="toggle">
            <i class="iconoir-nav-arrow-down"></i>
        </label>

    </a>

    <input
        type="checkbox"
        id="droplist5"
        class="hidden">

    <ul class="dropdown-1">

        @foreach($photographyCategories as $category)

            <li>

                <a href="{{ route('photography.show', $category->slug) }}">

                    {{ $category->title }}

                </a>

            </li>

        @endforeach

    </ul>

            </li>
                <li><a href="{{ route('makeup') }}">Makeup</a></li>
                <li><a href="{{ route('florist') }}">Florist</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('booking') }}">Book Now</a></li>
            </ul>


        </nav>

<!-- Hero Section -->

<div class="hero-slider lg:rounded-[30px] lg:rounded-2xl overflow-hidden">

    @foreach($heroSliders as $slider)

        <div class="relative lg:h-[700px] h-[400px]">

            <img src="{{ asset($slider->image) }}"
                alt="{{ $slider->title }}"
                class="w-full h-full object-cover object-center">

            <div
                class="absolute inset-0 lg:rounded-[30px] bg-[radial-gradient(circle_at_top,rgba(0,0,0,0.5)_0%,rgba(0,0,0,0.35)_45%,rgba(0,0,0,0.5)_100%)]">
            </div>

            <div
                class="xxl:w-2/5 lg:w-3/5 w-4/5 text-white absolute z-10 text-center top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">

                <h2 class="md:text-2xl lg:text-5xl font-bold heading-font">

                    {{ $slider->title }}

                </h2>

                <p class="hidden md:block lg:text-xl my-6">

                    {{ $slider->description }}

                </p>

            </div>

        </div>

    @endforeach

</div>
</section>

<!-- About Us -->

<section class="relative pt-10 px-3 lg:px-10 space-y-5 lg:space-y-10">

<div class="max-w-7xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-10">

        <div>

            <span
                class="inline-block px-3 py-1 bg-[#E6AC1E] text-white uppercase text-sm font-semibold mb-4">

                {{ $about->badge }}

            </span>

            <h1 class="text-2xl lg:text-3xl font-bold tracking-wide">

                {{ $about->title }}

            </h1>

        </div>

        <div class="lg:col-span-2 lg:ps-10">

            <p class="text-justify">

                {{ $about->description }}

            </p>

            <div class="text mt-4">

                <a href="{{ $about->button_link }}"
                    class="px-3 py-2 bg-slate-900 hover:bg-[#E6AC1E] text-white uppercase inline-flex items-center gap-2">

                    {{ $about->button_text }}

                    <i class="iconoir-arrow-up-right-circle-solid text-2xl"></i>

                </a>

            </div>

        </div>

    </div>
</div>

<!-- Banquet -->
<div class="max-w-7xl mx-auto bg-gradient-to-b from-white via-white/50 to-transparent pt-6 px-3 rounded-[40px] shadow-[0_-10px_20px_-14px_rgba(0,0,0,0.1)]">

    <div class="banquet-slider">

        @foreach($banquets as $banquet)

        <div class="group relative overflow-hidden rounded-3xl mx-3">

            <img src="{{ asset($banquet->image) }}"
                alt="{{ $banquet->title }}"
                class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">

            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>

            <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">

                <h3 class="text-2xl font-semibold leading-tight">

                    {{ $banquet->title }}

                </h3>

                <p class="mt-3 text-xs leading-1 text-white/90">

                    {{ $banquet->description }}

                </p>

            </div>

        </div>

        @endforeach

    </div>

</div>

        <!-- Scroller -->
        <div class="relative min-h-[300px] lg:min-h-[350px]">
            <div class="absolute inset-0 flex flex-col justify-center gap-6 z-10">
                <div class="scroller" data-speed="medium">
                    <ul class="tag-list scroller__inner">
                        <li><a href="#"><img src="assets/images/icons/ico1.png" class="w-6" alt=""> Marriage</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico2.png" class="w-6" alt=""> Reception</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico3.png" class="w-6" alt=""> Baby Shawer</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico4.png" class="w-6" alt=""> Annaprashan</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico5.png" class="w-6" alt=""> Birthday</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico6.png" class="w-6" alt=""> Upanayan</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico7.png" class="w-6" alt=""> Anniversary</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico1.png" class="w-6" alt=""> Engagement</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico2.png" class="w-6" alt=""> Sangeet</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico3.png" class="w-6" alt=""> Mehendi</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico4.png" class="w-6" alt=""> Get Together</a>
                        </li>
                        <li><a href="#"><img src="assets/images/icons/ico5.png" class="w-6" alt=""> Seminar</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico6.png" class="w-6" alt=""> Haldi</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico7.png" class="w-6" alt=""> Funeral</a></li>
                    </ul>
                </div>
                <div class="scroller" data-direction="right" data-speed="slow">
                    <ul class="tag-list scroller__inner">
                        <li><a href="#"><img src="assets/images/icons/ico1.png" class="w-6" alt=""> Marriage</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico2.png" class="w-6" alt=""> Reception</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico3.png" class="w-6" alt=""> Baby Shawer</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico4.png" class="w-6" alt=""> Annaprashan</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico5.png" class="w-6" alt=""> Birthday</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico6.png" class="w-6" alt=""> Upanayan</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico7.png" class="w-6" alt=""> Anniversary</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico1.png" class="w-6" alt=""> Engagement</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico2.png" class="w-6" alt=""> Sangeet</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico3.png" class="w-6" alt=""> Mehendi</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico4.png" class="w-6" alt=""> Get Together</a>
                        </li>
                        <li><a href="#"><img src="assets/images/icons/ico5.png" class="w-6" alt=""> Seminar</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico6.png" class="w-6" alt=""> Haldi</a></li>
                        <li><a href="#"><img src="assets/images/icons/ico7.png" class="w-6" alt=""> Funeral</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="absolute z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] rounded-full border-[10px] border-white bg-[#F2EEE7] shadow-[0_8px_40px_rgba(0,0,0,0.08)] uppercase flex flex-col justify-center items-center text-center">
                <h2 class="text-[36px] font-bold heading-font">Area of <span
                        class="text-[#E6AC1E] heading-font">Focus</span></h2>
                <a href="#"
                    class="bg-[#E6AC1E] hover:bg-[#101010] px-5 py-2 text-white font-semibold inline-block mt-3">Book
                    Now</a>
            </div>
        </div>

<!-- Why Choose Us -->
@if($whyChoose)

<div class="max-w-7xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-10">

        <div class="space-y-4 lg:sticky lg:top-[120px] self-start">

            <span class="inline-block px-3 py-1 bg-[#E6AC1E] text-white uppercase text-sm font-semibold">

                {{ $whyChoose->badge }}

            </span>

            <h2 class="text-2xl lg:text-3xl font-bold tracking-wide">

                {{ $whyChoose->title }}

            </h2>

            <p>

                {{ $whyChoose->description }}

            </p>

            <img src="{{ asset($whyChoose->image) }}"
                 class="w-full pt-6"
                 alt="{{ $whyChoose->title }}">

        </div>

        <div class="lg:col-span-2 lg:ps-10 space-y-4 lg:space-y-6 pb-10 lg:pb-20">

            @foreach($whyChooseFeatures as $feature)

            <div
                class="border border-dashed border-[#DFD7CB] bg-white p-4 lg:p-6 rounded-xl space-y-3 shadow-[0_8px_40px_rgba(0,0,0,0.08)]">

                <h2 class="text-xl font-semibold">

                    {{ $feature->title }}

                </h2>

                <p>

                    {{ $feature->description }}

                </p>

            </div>

            @endforeach

        </div>

    </div>

</div>

@endif

    </section>

<!-- Testimonial -->
@if($testimonialSection)

<section class="bg-[#846519] py-10 lg:py-20 min-h-[400px]">

    <div class="max-w-7xl mx-auto px-3">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-10">

            <!-- Left Side -->

            <div class="space-y-4 text-white">

                <span class="inline-block px-3 py-1 bg-[#E6AC1E] text-white uppercase text-sm font-semibold">

                    {{ $testimonialSection->badge }}

                </span>

                <h2 class="text-2xl lg:text-3xl font-bold tracking-wide">

                    {{ $testimonialSection->title }}

                </h2>

                <p>

                    {{ $testimonialSection->description }}

                </p>

                <div class="flex items-center gap-4 pt-8">

                    <div class="flex -space-x-3">

                        <img src="{{ asset('assets/images/users/user1.png') }}" class="w-8 rounded-full border border-white" alt="">

                        <img src="{{ asset('assets/images/users/user2.png') }}" class="w-8 rounded-full border border-white" alt="">

                        <img src="{{ asset('assets/images/users/user3.png') }}" class="w-8 rounded-full border border-white" alt="">

                        <img src="{{ asset('assets/images/users/user4.png') }}" class="w-8 rounded-full border border-white" alt="">

                        <img src="{{ asset('assets/images/users/user5.png') }}" class="w-8 rounded-full border border-white" alt="">

                    </div>

                    <h3 class="text-lg font-medium">

                        ( {{ $testimonialSection->review_text }} )

                    </h3>

                </div>

            </div>

            <!-- Right Side -->

            <div class="lg:col-span-2 lg:ps-10">

                <div class="testi-slider">

                    @foreach($testimonials as $testimonial)

                    <div class="rounded-3xl border border-white/80 bg-white/10 p-4 lg:p-8 text-white mx-3">

                        <p class="text-sm leading-[1.7]">

                            {{ $testimonial->description }}

                        </p>

                        <div class="mt-4 flex flex-col">

                            <h4 class="text-lg font-semibold text-white">

                                {{ $testimonial->client_name }}

                            </h4>

                            @if($testimonial->designation)

                            <small class="text-white/80">

                                {{ $testimonial->designation }}

                            </small>

                            @endif

                            <div class="flex items-center gap-1 text-[#F8B400] text-lg mt-2">

                                @for($i = 1; $i <= $testimonial->rating; $i++)

                                    <i class="ri-star-fill"></i>

                                @endfor

                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

@endif

    <section class="max-w-7xl mx-auto px-3 lg:px-0 py-10 lg:py-20 space-y-6">
@if($blogSection)

<div class="space-y-3">

    <span class="inline-block px-3 py-1 bg-[#E6AC1E] text-white uppercase text-sm font-semibold">

        {{ $blogSection->badge }}

    </span>

    <h2 class="text-2xl lg:text-3xl font-bold tracking-wide">

        {{ $blogSection->title }}

    </h2>

</div>

@endif


@php
    $featuredBlog = $blogs->first();
    $otherBlogs = $blogs->skip(1)->take(3);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6">

    {{-- Featured Blog --}}
    @if($featuredBlog)

    <div class="border border-[#E6AC1E] bg-white/20 backdrop-blur-md p-4 lg:p-6 space-y-3">

        <img src="{{ asset($featuredBlog->image) }}"
            class="h-[270px] w-full object-cover">

        <h3 class="text-lg font-semibold">
            {{ $featuredBlog->title }}
        </h3>

        <p class="line-clamp-3">
            {{ $featuredBlog->short_description }}
        </p>

        <div class="flex justify-between items-center">

            <span class="text-sm">
                <i class="ri-time-line"></i>
                By {{ $featuredBlog->author }}
                |
                {{ \Carbon\Carbon::parse($featuredBlog->publish_date)->format('d M Y') }}
            </span>

            <a href="{{ route('blog.show',$featuredBlog->slug) }}"
                class="px-3 py-2 bg-[#E6AC1E] hover:bg-[#101010] text-white font-semibold inline-flex items-center gap-2">

                Read More

                <i class="iconoir-arrow-up-right-circle-solid text-lg"></i>

            </a>

        </div>

    </div>

    @endif

    {{-- Small Blogs --}}
    <div class="border border-[#E6AC1E] bg-white/20 backdrop-blur-md p-4 lg:p-6 space-y-3">

        @foreach($otherBlogs as $blog)

        <div class="grid grid-cols-1 lg:grid-cols-2 bg-white overflow-hidden shadow-sm">

            <div class="overflow-hidden">

                <img src="{{ asset($blog->image) }}"
                    alt="{{ $blog->title }}"
                    class="w-full h-[140px] object-cover transition duration-500 hover:scale-105">

            </div>

            <div class="flex flex-col justify-between p-4">

                <div>

                    <h3 class="text-sm leading-tight font-semibold line-clamp-2 mb-2">

                        {{ $blog->title }}

                    </h3>

                    <p class="line-clamp-2 text-xs">

                        {{ $blog->short_description }}

                    </p>

                </div>

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-1">

                        <i class="ri-calendar-2-line text-xl"></i>

                        <span class="text-xs font-medium text-[#1F2937]">

                            {{ \Carbon\Carbon::parse($blog->publish_date)->format('d M, Y') }}

                        </span>

                    </div>

                    {{-- <a href="{{ route('blog.details',$blog->slug) }}"
                        class="text-[#F4B400] text-xs font-semibold hover:underline">

                        Learn More

                    </a> --}}

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>


    </section>

<section class="relative pb-10 lg:pb-20">

    <div class="max-w-7xl mx-auto px-3 lg:px-0">

        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 xl:gap-20">

            <!-- Left Side -->

            <div>

                @if($faqSection)

                <span class="inline-flex bg-[#E6AC1E] text-white text-sm font-semibold uppercase px-4 py-2">

                    {{ $faqSection->badge }}

                </span>

                <h2 class="text-2xl lg:text-3xl font-bold tracking-wide mt-4">

                    {{ $faqSection->title }}

                </h2>

                <div class="mt-10 bg-[#EFEBE2] p-10">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-lg text-gray-800">

                                Call Support

                            </p>

                            <a href="tel:{{ $faqSection->phone }}"
                                class="mt-2 block text-2xl font-semibold">

                                {{ $faqSection->phone }}

                            </a>

                        </div>

                        <i class="ri-customer-service-2-line text-5xl text-[#E6AC1E]"></i>

                    </div>

                    <hr class="my-10 border-[#DDD5C8]">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-lg text-gray-800">

                                Mail Support

                            </p>

                            <a href="mailto:{{ $faqSection->email }}"
                                class="mt-2 block text-2xl font-semibold break-all">

                                {{ $faqSection->email }}

                            </a>

                        </div>

                        <i class="ri-mail-line text-5xl text-[#E6AC1E]"></i>

                    </div>

                </div>

                @endif

            </div>

            <!-- Right Side -->

            <div class="space-y-0">

                @foreach($faqs as $faq)

                <div class="faq-item {{ $loop->first ? 'active' : '' }} border-b border-black/5 last:border-b-0 py-6">

                    <button
                        type="button"
                        class="faq-btn w-full flex items-start justify-between text-left">

                        <h3 class="text-lg lg:text-xl font-semibold pr-6">

                            {{ $faq->question }}

                        </h3>

                        <i class="{{ $loop->first ? 'ri-subtract-line' : 'ri-add-line' }} text-3xl transition-all"></i>

                    </button>

                    <div class="faq-content">

                        <p class="text-gray-700">

                            {{ $faq->answer }}

                        </p>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</section>

    <section class="bg-[url('assets/images/bg-enquiry.jpg')] bg-no-repeat bg-fixed bg-cover bg-center px-3 py-10 lg:py-20">
        <div class="max-w-4xl mx-auto p-4 lg:p-12 bg-white/80 backdrop-blur-md">
            <div class="text-center space-y-2">
                <h2 class="uppercase">Let's Plan Your Perfect Event</h2>
                <h3 class="font-semibold text-2xl lg:text-3xl">Submit Your Enquiry Today and Let's Create Something Extraordinary!</h3>
            </div>
<form action="{{ route('enquiry.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 mt-10">

    @csrf

    <input
        type="text"
        name="name"
        placeholder="Enter Your Name"
        value="{{ old('name') }}"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

    <input
        type="email"
        name="email"
        placeholder="Enter Email Address"
        value="{{ old('email') }}"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

    <input
        type="tel"
        name="phone"
        placeholder="Enter Phone No."
        value="{{ old('phone') }}"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

    <select
        name="event_type"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

        <option value="">Select Event Type</option>

        <option value="Wedding" {{ old('event_type') == 'Wedding' ? 'selected' : '' }}>
            Wedding
        </option>

        <option value="Birthday" {{ old('event_type') == 'Birthday' ? 'selected' : '' }}>
            Birthday
        </option>

        <option value="Anniversary" {{ old('event_type') == 'Anniversary' ? 'selected' : '' }}>
            Anniversary
        </option>

        <option value="Corporate Event" {{ old('event_type') == 'Corporate Event' ? 'selected' : '' }}>
            Corporate Event
        </option>

        <option value="Other" {{ old('event_type') == 'Other' ? 'selected' : '' }}>
            Other
        </option>

    </select>

    <input
        type="date"
        name="event_date"
        value="{{ old('event_date') }}"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

    <input
        type="number"
        name="headcount"
        placeholder="Enter No of Headcount"
        value="{{ old('headcount') }}"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

    <select
        name="package"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

        <option value="">Select Package</option>

        <option value="Silver" {{ old('package') == 'Silver' ? 'selected' : '' }}>
            Silver Package
        </option>

        <option value="Gold" {{ old('package') == 'Gold' ? 'selected' : '' }}>
            Gold Package
        </option>

        <option value="Platinum" {{ old('package') == 'Platinum' ? 'selected' : '' }}>
            Platinum Package
        </option>

    </select>

    <select
        name="location"
        class="px-4 py-3 bg-transparent border border-black/60 outline-none">

        <option value="">Select Location</option>

        <option value="Nikunja Banquet" {{ old('location') == 'Nikunja Banquet' ? 'selected' : '' }}>
            Nikunja Banquet
        </option>

        <option value="Upalakshya Banquet" {{ old('location') == 'Upalakshya Banquet' ? 'selected' : '' }}>
            Upalakshya Banquet
        </option>

        <option value="4MTPS Banquet" {{ old('location') == '4MTPS Banquet' ? 'selected' : '' }}>
            4MTPS Banquet
        </option>

    </select>

    <div class="col-span-2 text-center">

        <button
            type="submit"
            class="px-3 py-2 bg-[#E6AC1E] hover:bg-[#101010] text-white font-semibold inline-flex items-center gap-2">

            Enquire Now

            <i class="iconoir-arrow-up-right-circle-solid text-lg"></i>

        </button>

        <a href="tel:8017129924"
            class="px-3 py-2 border border-black hover:bg-[#101010] hover:text-white text-black font-semibold inline-flex items-center gap-2">

            Request Call

        </a>

    </div>

</form>
</div>
</section>

@endsection