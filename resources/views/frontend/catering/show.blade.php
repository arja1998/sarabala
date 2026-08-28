@extends('frontend.layouts.app')

@section('title', $category->meta_title ?: $category->title)

@section('meta_description', $category->meta_description)

@section('meta_keywords', $category->meta_keywords)

@section('canonical', route('frontend.catering.show', $category->slug))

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

        @foreach($cateringCategories as $cateringCategory)

            <li>

                <a href="{{ route('frontend.catering.show', $cateringCategory->slug) }}">

                    {{ $cateringCategory->title }}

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

        @foreach($photographyCategories as $photoCategory)

            <li>

                <a href="{{ route('photography.show', $photoCategory->slug) }}">

                    {{ $photoCategory
                    ->title }}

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

        <div class="max-w-7xl mx-auto text-center space-y-4 lg:space-y-8">

            <h1 class="text-4xl lg:text-6xl font-bold">
                {{ $category->hero_title }}
            </h1>

            <p class="mt-4 max-w-4xl mx-auto">
                {!! $category->hero_description !!}
            </p>

        </div>

    </div>

</section>


<section class="pb-10 lg:pb-20 relative">

    <div class="max-w-7xl w-full mx-auto">

        <div class="catering-packages-grid">
            

            @foreach($category->packages as $package)

                <div class="catering-card">

                    <!-- Card Header -->
                    <div class="catering-card-header">

                        Package: {{ $package->package_name }}

                    </div>

                    <!-- Card Body -->
                    <div class="catering-card-body">

                        <!-- Menu Column -->
                        <div class="menu-column">

                            <h4>MENU ITEMS</h4>

                            <div class="menu-list">

                                @foreach($package->items as $item)

                                    <div class="menu-item">

                                        {{ $item->item_name }}

                                    </div>

                                @endforeach

                            </div>

                        </div>

                        <!-- Pricing Column -->
                        <div class="price-column">

                            <h4>PRICING (PER PLATE)</h4>

                            <div class="price-list">

                                @foreach($package->prices as $price)

                                    <div class="price-row">

                                        <span>

                                            {{ $price->guest_range }} Guests

                                        </span>

                                        <strong>

                                            ₹{{ number_format($price->price) }} / plate

                                        </strong>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="catering-card-footer">

<a href="{{ route('booking', [
    'service_category' => 'catering',
    'sub_category'     => $category->title,
    'package_name'     => $package->package_name,
]) }}"
class="book-btn">
    BOOK NOW
</a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>



<!-- Call -->

<a href="tel:+919876543210" class="floating-btn call-btn">
    <i class="ri-phone-fill"></i>
</a>

<!-- WhatsApp -->

<a href="https://wa.me/919876543210"
   target="_blank"
   class="floating-btn whatsapp-btn">

    <i class="ri-whatsapp-fill"></i>

</a>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>

    // Sticky Header

    var nav = document.querySelector(".navigation");

    window.onscroll = function () {

        if (document.documentElement.scrollTop > 0) {

            nav.classList.add("scroll-on");

        } else {

            nav.classList.remove("scroll-on");

        }

    };

</script>

</body>

@endsection