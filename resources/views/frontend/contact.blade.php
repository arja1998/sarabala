@extends('frontend.layouts.app')

@section('content')

<body class="amber-glow">
    <section class="relative pt-[200px] pb-[70px] z-10">
 <nav class="navMenu absolute inset-x-4 lg:inset-x-10 top-3 lg:top-6 z-20 flex justify-between items-center">
            <a href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.webp') }}" alt="" class="h-12 lg:h-[60px]"></a>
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
        <div class="text-black relative z-10">
            <div class="max-w-7xl mx-auto px-5 text-center">
                <h1 class="text-4xl lg:text-6xl font-bold">Contact Us</h1>
                <p class="mt-4 max-w-2xl mx-auto">
                    We'd love to hear from you. Get in touch with our team for banquet bookings, event planning, catering, or any enquiries.
                </p>
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-20 relative">
        <div class="max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        
            <!-- Left Side: Information Column -->
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <!-- Custom Blue Pill Badge -->
                    <span class="inline-block px-5 py-2 rounded-full border border-white text-white font-medium text-sm mb-6 bg-amber-500">
                        Contact Us
                    </span>
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight leading-tight text-neutral-900">
                        We're Here <br>to Help!
                    </h1>
                    <p class="mt-4 text-neutral-500 text-sm md:text-base leading-relaxed">
                        Have questions or need assistance? Contact us at Coreik for support or to discuss your project.
                    </p>
                </div>
    
                <!-- Meta Contact Items -->
                <div class="space-y-6 pt-2">
    
                    <!-- Call Us -->
                    <div class="flex items-start space-x-4">
                        <div class="p-3 border border-neutral-200 rounded-xl bg-white text-neutral-700 shadow-sm">
                            <i class="iconoir-phone-solid text-neutral-600"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-neutral-900 text-base">Call Us</h3>
                            <p class="text-neutral-500 text-sm mt-0.5 mb-1">Speak with Our Team – Available 9 AM to 9 PM</p>
                            <div class="flex flex-col">
                                <a href="tel:8100280787" class="font-semibold">+91 81002 80787</a>
                                <a href="tel:8617711900" class="font-semibold">+91 86177 11900</a>
                                <a href="tel:8017177956" class="font-semibold">+91 80171 77956</a>
                            </div>
                        </div>
                    </div>
    
                    <!-- Visit Us -->
                    <div class="flex items-start space-x-4">
                        <div class="p-3 border border-neutral-200 rounded-xl bg-white text-neutral-700 shadow-sm">
                            <i class="iconoir-mail-solid text-neutral-600"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-neutral-900 text-base">Mail Us</h3>
                            <a href="mailto:sppradhan2017@gmail.com" class="font-semibold">sppradhan2017@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>
    
            <!-- Right Side: Contact Form Column -->
<!-- Right Side: Contact Form Column -->
<div class="lg:col-span-7 w-full p-6 lg:p-10 bg-white rounded-2xl shadow-lg">

    @if(session('success'))
<div class="mb-6 rounded-xl border border-green-200 bg-green-100 px-5 py-4 text-green-800 shadow-sm">
    <div class="flex items-center">
        <svg class="w-6 h-6 mr-3 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M5 13l4 4L19 7" />
        </svg>

        <div>
            <h4 class="font-semibold">Thank You!</h4>
            <p>{{ session('success') }}</p>
        </div>
    </div>
</div>
@endif

    <form action="{{ route('contact.enquiry.store') }}" method="POST" class="space-y-6">

        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div class="space-y-2">
                <label for="name" class="block text-sm font-bold text-neutral-800">
                    Your Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="John Doe"
                    required
                    class="w-full px-5 py-3.5 border border-neutral-200 rounded-xl text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 transition-all">

                @error('name')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            <div class="space-y-2">

                <label for="phone" class="block text-sm font-bold text-neutral-800">
                    Phone
                    <span class="text-neutral-400 font-normal">(optional)</span>
                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="+91 9876543210"
                    class="w-full px-5 py-3.5 border border-neutral-200 rounded-xl text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 transition-all">

                @error('phone')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div class="space-y-2">

                <label for="email" class="block text-sm font-bold text-neutral-800">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="example@domain.com"
                    required
                    class="w-full px-5 py-3.5 border border-neutral-200 rounded-xl text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 transition-all">

                @error('email')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            <div class="space-y-2">

                <label for="subject" class="block text-sm font-bold text-neutral-800">
                    Subject
                </label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    value="{{ old('subject') }}"
                    placeholder="Which topic are you interested in?"
                    required
                    class="w-full px-5 py-3.5 border border-neutral-200 rounded-xl text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 transition-all">

                @error('subject')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="space-y-2">

            <label for="message" class="block text-sm font-bold text-neutral-800">
                Your Message
            </label>

            <textarea
                id="message"
                name="message"
                rows="4"
                placeholder="Write your message here"
                required
                class="w-full px-5 py-4 border border-neutral-200 rounded-xl text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 transition-all resize-none">{{ old('message') }}</textarea>

            @error('message')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        <div class="text-end">

            <button
                type="submit"
                class="inline-flex items-center justify-center space-x-2 px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-full transition-colors duration-150 group shadow-sm shadow-blue-500/10">

                <span>Send Now</span>

                <i data-lucide="send" class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform"></i>

            </button>

        </div>

    </form>

</div>
    
        </div>
    </section>

    <section class="pb-10 lg:pb-20">
        <!-- Banquet -->
        <div class="max-w-7xl mx-auto bg-gradient-to-b from-white via-white/50 to-transparent pt-6 px-3 rounded-[40px] shadow-[0_-10px_20px_-14px_rgba(0,0,0,0.1)]">
            <div class="text-center mb-6">
                <span class="inline-block px-3 py-1 bg-[#E6AC1E] text-white uppercase text-sm font-semibold mb-2">Location</span>
                <h2 class="text-2xl lg:text-3xl font-bold tracking-wide">Explore Our Banquet Halls</h2>
            </div>
            <div class="banquet-slider">
                <div class="group relative overflow-hidden rounded-3xl mx-3">
                    <!-- Image -->
                    <img src="assets/images/banquet/VCCCH.jpg" alt="VCCCH Banquet"
                        class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">
                        <h3 class="text-2xl font-semibold leading-tight">
                            VCCCH Banquet
                        </h3>
                        <p class="mt-3 text-xs leading-1 text-white/90">
                            Vidyasagar Central Club Community Hall excels at
                            hosting any festivities and special occasions
                        </p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-3xl mx-3">
                    <!-- Image -->
                    <img src="assets/images/banquet/ERMS.jpg" alt="VCCCH Banquet"
                        class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">
                        <h3 class="text-2xl font-semibold leading-tight">
                            ERMS Banquet
                        </h3>
                        <p class="mt-3 text-xs leading-1 text-white/90">
                            Vidyasagar Central Club Community Hall excels at
                            hosting any festivities and special occasions
                        </p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-3xl mx-3">
                    <!-- Image -->
                    <img src="assets/images/banquet/Aguan.jpg" alt="VCCCH Banquet"
                        class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">
                        <h3 class="text-2xl font-semibold leading-tight">
                            Aguan Banquet
                        </h3>
                        <p class="mt-3 text-xs leading-1 text-white/90">
                            Vidyasagar Central Club Community Hall excels at
                            hosting any festivities and special occasions
                        </p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-3xl mx-3">
                    <!-- Image -->
                    <img src="assets/images/banquet/VCCCH.jpg" alt="VCCCH Banquet"
                        class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">
                        <h3 class="text-2xl font-semibold leading-tight">
                            VCCCH Banquet
                        </h3>
                        <p class="mt-3 text-xs leading-1 text-white/90">
                            Vidyasagar Central Club Community Hall excels at
                            hosting any festivities and special occasions
                        </p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-3xl mx-3">
                    <!-- Image -->
                    <img src="assets/images/banquet/ERMS.jpg" alt="VCCCH Banquet"
                        class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">
                        <h3 class="text-2xl font-semibold leading-tight">
                            ERMS Banquet
                        </h3>
                        <p class="mt-3 text-xs leading-1 text-white/90">
                            Vidyasagar Central Club Community Hall excels at
                            hosting any festivities and special occasions
                        </p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-3xl mx-3">
                    <!-- Image -->
                    <img src="assets/images/banquet/Aguan.jpg" alt="VCCCH Banquet"
                        class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-110">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 text-center text-white">
                        <h3 class="text-2xl font-semibold leading-tight">
                            Aguan Banquet
                        </h3>
                        <p class="mt-3 text-xs leading-1 text-white/90">
                            Vidyasagar Central Club Community Hall excels at
                            hosting any festivities and special occasions
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- Call -->

    <a href="tel:+919876543210" class="floating-btn call-btn">
        <i class="ri-phone-fill"></i>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/919876543210" target="_blank" class="floating-btn whatsapp-btn">
        <i class="ri-whatsapp-fill"></i>
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="assets/js/scroller.js"></script>
    <!-- <script src="https://unpkg.com/lenis@1.3.11/dist/lenis.min.js"></script> -->
    <script>
        // Sticky Header
        var nav = document.querySelector(".navigation");
        window.onscroll = function () {
            if (document.documentElement.scrollTop > 0) {
                nav.classList.add("scroll-on");
            }
            else {
                nav.classList.remove("scroll-on");
            }
        }
        // Banquet Slider
        $('.banquet-slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: false,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev"><i class="ri-arrow-left-line"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="ri-arrow-right-line"></i></button>',
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
        // FAQ Accordion
        const faqItems = document.querySelectorAll(".faq-item");
        faqItems.forEach(item => {
            const btn = item.querySelector(".faq-btn");
            const content = item.querySelector(".faq-content");
            const icon = item.querySelector("i");
            // First item open
            if (item.classList.contains("active")) {
                content.style.maxHeight = content.scrollHeight + "px";
                icon.classList.remove("ri-add-line");
                icon.classList.add("ri-subtract-line");
            }
            btn.addEventListener("click", () => {
                const isActive = item.classList.contains("active");
                // Close all
                faqItems.forEach(el => {
                    el.classList.remove("active");
                    el.querySelector(".faq-content").style.maxHeight = null;
                    const i = el.querySelector("i");
                    i.classList.remove("ri-subtract-line");
                    i.classList.add("ri-add-line");
                });
                // Open clicked item
                if (!isActive) {
                    item.classList.add("active");
                    content.style.maxHeight = content.scrollHeight + "px";

                    icon.classList.remove("ri-add-line");
                    icon.classList.add("ri-subtract-line");
                }
            });
        });
    </script>

   {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>

@if(session('scrollTop'))
history.scrollRestoration = "manual";
window.scrollTo(0,0);
document.documentElement.scrollTop = 0;
document.body.scrollTop = 0;
@endif

window.onload = function(){

    Swal.fire({
        icon: 'success',
        title: 'Thank You!',
        text: "{{ session('success') }}",
        confirmButtonColor: '#E6AC1E',
        confirmButtonText: 'OK',
        heightAuto: false
    });

};

</script>
@endif --}}
</body>
@endsection