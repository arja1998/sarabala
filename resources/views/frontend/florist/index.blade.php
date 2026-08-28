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
    <div class="max-w-7xl mx-auto text-center">

        <h1 class="text-4xl lg:text-6xl font-bold">
            {{ $page->banner_title }}
        </h1>

        @if($page->banner_description)
            <div class="mt-4 max-w-4xl mx-auto">
                {!! $page->banner_description !!}
            </div>
        @endif

    </div>
</div>
        
</section>

<section class="py-10 lg:py-20 relative space-y-10 lg:space-y-20">

    @foreach($page->services->sortBy('serial') as $index => $service)

        @if($service->status)

        <div class="max-w-7xl w-full mx-auto flex flex-col lg:flex-row items-end gap-6 lg:gap-10">

            <div class="w-full lg:w-3/5 space-y-4 lg:space-y-6">

                <h2 class="text-xl lg:text-3xl font-semibold">
                    <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    {{ $service->title }}
                </h2>

                <div>
                    {!! $service->description !!}
                </div>

                @if($service->button_text)

                    <a href="{{ route('booking', [
                        'service_category' => 'florist',
                        'sub_category'     => $service->title,
                    ]) }}"
                    class="px-4 py-2 font-medium bg-slate-900 hover:bg-[#E6AC1E] text-white uppercase inline-flex items-center gap-2">

                        {{ $service->button_text ?: 'Book Now' }}

                        <i class="iconoir-arrow-up-right-circle-solid text-2xl"></i>

                    </a>

                @endif

                @if($service->images->count())

                <div class="multiple-slider -mx-2">

                    @foreach($service->images as $image)

                        <div class="px-2">

                            <img
                                src="{{ asset('uploads/florist/'.$image->image) }}"
                                alt="{{ $service->title }}"
                                class="rounded-xl h-[140px] w-full object-cover">

                        </div>

                    @endforeach

                </div>

                @endif

            </div>

            <div class="w-full lg:w-2/5">

                <div class="single-slider">

                    @if($service->main_image)

                        <img
                            src="{{ asset('uploads/florist/'.$service->main_image) }}"
                            alt="{{ $service->title }}"
                            class="rounded-2xl h-[320px] w-full object-cover">

                    @endif

                    @foreach($service->images as $image)

                        <img
                            src="{{ asset('uploads/florist/'.$image->image) }}"
                            alt="{{ $service->title }}"
                            class="rounded-2xl h-[320px] w-full object-cover">

                    @endforeach

                </div>

            </div>

        </div>

        @endif

    @endforeach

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
        // Single Slider
        $('.single-slider').slick({
            dots: false,
            arrows: false,
            prevArrow: '<button type="button" class="slick-prev"><i class="ri-arrow-left-line"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="ri-arrow-right-line"></i></button>',
            autoplay: true,
            autoplaySpeed: 3000,
            pauseOnHover: false
        });
        // Multiple Slider
        $('.multiple-slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: false,
            arrows: false,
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
</body>

</html>

@endsection