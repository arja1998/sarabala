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
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-10">

        <div class="space-y-4">

            <h1 class="text-2xl lg:text-4xl font-bold">
                {{ $content->title ?? '' }}
            </h1>

            @if(!empty($content->description_1))
                <p>{!! nl2br(e($content->description_1)) !!}</p>
            @endif

            @if(!empty($content->description_2))
                <p>{!! nl2br(e($content->description_2)) !!}</p>
            @endif

            @if(!empty($content->description_3))
                <p>{!! nl2br(e($content->description_3)) !!}</p>
            @endif

            @if(!empty($content->description_4))
                <p>{!! nl2br(e($content->description_4)) !!}</p>
            @endif

            <div class="flex gap-4">

                <a href="{{ $content->book_button_link ?? '#' }}"
                   class="px-4 py-2 bg-[#E6AC1E] hover:bg-[#101010] text-white font-semibold inline-flex items-center gap-2">

                    {{ $content->book_button_text ?? 'Book Now' }}

                    <i class="iconoir-arrow-up-right-circle-solid text-lg"></i>

                </a>

                <a href="tel:{{ $content->call_number ?? '' }}"
                   class="px-4 py-2 border border-black hover:bg-[#101010] hover:text-white text-black font-semibold inline-flex items-center gap-2">

                    {{ $content->call_button_text ?? 'Request Call' }}

                </a>

            </div>

        </div>

        <div class="single-slider">

            @forelse($sliderImages as $image)

                <img
                    src="{{ asset('uploads/makeup/'.$image->image) }}"
                    alt="Makeup Slider"
                    class="rounded-2xl h-[400px] w-full object-cover">

            @empty

                <img
                    src="{{ asset('assets/images/no-image.png') }}"
                    alt="No Image"
                    class="rounded-2xl h-[400px] w-full object-cover">

            @endforelse

        </div>

    </div>
</div>
    </section>

<section class="pb-10 lg:pb-20 relative space-y-10 lg:space-y-20">

    <div class="max-w-7xl w-full mx-auto grid grid-cols-2 lg:grid-cols-4 items-end gap-4 lg:gap-6">

        <div class="col-span-2 lg:col-span-4 text-center">
            <h2 class="text-xl lg:text-3xl font-bold">
                Our Latest Portfolio
            </h2>
        </div>

        @forelse($portfolioImages as $portfolio)

            <a
                data-fancybox="gallery"
                href="{{ asset('uploads/makeup/portfolio/' . $portfolio->image) }}"
                class="group overflow-hidden rounded-xl shadow-lg relative">

                <img
                    src="{{ asset('uploads/makeup/portfolio/' . $portfolio->image) }}"
                    alt="Makeup Portfolio"
                    class="w-full h-60 object-cover transition duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">

                    <div class="w-14 h-14 rounded-full bg-amber-500 flex items-center justify-center scale-75 group-hover:scale-100 transition-all duration-300">
                        <i class="ri-zoom-in-line text-2xl text-white"></i>
                    </div>

                </div>

            </a>

        @empty

            <div class="col-span-2 lg:col-span-4 text-center py-10">
                <h5 class="text-gray-500">
                    No portfolio images available.
                </h5>
            </div>

        @endforelse

    </div>

</section>

<section class="makeup-pricing-section">

    <div class="container-fluid">

        @foreach($services as $service)

        <div class="service-block">

            <div class="section-title text-center mb-5">

                <h2>{{ $service->title }}</h2>

            </div>

            <div class="package-grid">

                @foreach($service->packages as $package)

                <div class="package-card">

                    <div class="package-header">

                        <h3>{{ $package->package_name }}</h3>

                    </div>

                    <table class="package-table">

                        <thead>

                            <tr>

                                <th>Product</th>

                                <th>Rate</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($package->items as $item)

                            <tr>

                                <td>{{ $item->brand_name }}</td>

                                <td>₹{{ number_format($item->price) }}</td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <div class="package-footer">

<a href="{{ route('booking', [
    'service_category' => 'makeup',
    'sub_category'     => $service->title,
    'package_name'     => $package->package_name,
]) }}">
    Book Now
</a>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

        @endforeach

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
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.umd.js"></script>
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
            arrows: true,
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
        Fancybox.bind("[data-fancybox='gallery']", {
            animated: true,
            showClass: "f-fadeIn",
            hideClass: "f-fadeOut",
            dragToClose: true,
            Toolbar: {
                display: [
                    "zoom",
                    "fullscreen",
                    "slideshow",
                    "thumbs",
                    "close"
                ]
            }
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

    document.querySelectorAll('.pricing-card').forEach(card=>{

    const tabs=card.querySelectorAll('.package-tab');

    const boxes=card.querySelectorAll('.package-box');

    tabs.forEach(tab=>{

        tab.addEventListener('click',function(){

            tabs.forEach(t=>{

                t.classList.remove('bg-amber-600','text-white');

                t.classList.add('bg-gray-100','text-gray-700');

            });

            this.classList.remove('bg-gray-100','text-gray-700');

            this.classList.add('bg-amber-600','text-white');

            boxes.forEach(box=>box.classList.add('hidden'));

            card.querySelector('#'+this.dataset.target).classList.remove('hidden');

        });

    });

});
</body>

@endsection