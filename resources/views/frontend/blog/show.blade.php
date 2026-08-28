@extends('frontend.layouts.app')

@section('title', $blog->meta_title ?: $blog->title)

@section('meta_description', $blog->meta_description)

@section('meta_keywords', $blog->meta_keywords)

@section('canonical', route('blog.show', $blog->slug))

@section('content')

@if($blog->schema_data)
{!! $blog->schema_data !!}
@endif

<body class="amber-glow">

<!-- =========================
        HERO SECTION
========================== -->

<section class="relative pt-[200px] pb-[80px]">

    <nav class="navMenu absolute inset-x-4 lg:inset-x-10 top-3 lg:top-6 z-20 flex justify-between items-center">

        <a href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo.webp') }}" alt="" class="h-12 lg:h-[60px]">
        </a>

        <label for="menubrop" class="bartoggle">
            <i class="iconoir-menu-scale"></i>
        </label>

        <input type="checkbox" id="menubrop" class="hidden">

        <ul class="NavMenu">

            <label for="menubrop" class="bartoggle !absolute right-3 top-3">
                <i class="iconoir-xmark"></i>
            </label>

            <li><a href="{{ route('home') }}">Home</a></li>

            <li>

                <a href="#">
                    Banquet

                    <label for="droplist2" class="toggle">
                        <i class="iconoir-nav-arrow-down"></i>
                    </label>

                </a>

                <input type="checkbox" id="droplist2" class="hidden">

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

            <li>

                <a href="#">
                    Panjika

                    <label for="droplist3" class="toggle">
                        <i class="iconoir-nav-arrow-down"></i>
                    </label>

                </a>

                <input type="checkbox" id="droplist3" class="hidden">

                <ul class="dropdown-1">

                    @foreach($panjikas as $panjika)

                    <li>

                        <a href="{{ route('panjika.show',$panjika->slug) }}">

                            {{ $panjika->title }}

                        </a>

                    </li>

                    @endforeach

                </ul>

            </li>

            <li>

                <a href="#">
                    Catering

                    <label for="droplist4" class="toggle">
                        <i class="iconoir-nav-arrow-down"></i>
                    </label>

                </a>

                <input type="checkbox" id="droplist4" class="hidden">

                <ul class="dropdown-1">

                    @foreach($cateringCategories as $item)

                    <li>

                        <a href="{{ route('frontend.catering.show',$item->slug) }}">

                            {{ $item->title }}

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

                <input type="checkbox" id="droplist5" class="hidden">

                <ul class="dropdown-1">

                    @foreach($photographyCategories as $item)

                    <li>

                        <a href="{{ route('photography.show',$item->slug) }}">

                            {{ $item->title }}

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

    <div class="container-fluid">

 

        <div class="blog-header">

            <h1>

                {{ $blog->title }}

            </h1>

            <div class="blog-meta">

                <span>

                    <i class="ri-calendar-line"></i>

                    {{ \Carbon\Carbon::parse($blog->publish_date)->format('d M Y') }}

                </span>

                <span>

                    <i class="ri-user-line"></i>

                    {{ $blog->author }}

                </span>

            </div>

        </div>

    </div>

</section>

<!-- =========================
        BLOG CONTENT
========================== -->

<section class="blog-details-section">

    <div class="container">

        <div class="blog-layout">

            <div class="blog-main">

                <div class="blog-image">

                    <img src="{{ asset($blog->image) }}"
                        alt="{{ $blog->title }}">

                </div>

                @if($blog->short_description)

                <div class="blog-short-description">

                    {{ $blog->short_description }}

                </div>

                @endif

                <div class="blog-content">

                    {!! $blog->description !!}

                </div>
                            </div>

                <!-- Previous / Next -->

                <div class="blog-navigation">

                    @if($previousBlog)

                    <a href="{{ route('blog.show',$previousBlog->slug) }}"
                        class="blog-nav-card">

                        <small>← Previous Article</small>

                        <h4>{{ $previousBlog->title }}</h4>

                    </a>

                    @else

                    <div></div>

                    @endif

                    @if($nextBlog)

                    <a href="{{ route('blog.show',$nextBlog->slug) }}"
                        class="blog-nav-card text-end">

                        <small>Next Article →</small>

                        <h4>{{ $nextBlog->title }}</h4>

                    </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ==========================
        RELATED BLOGS
=========================== -->

<section class="related-blog-section">

    <div class="container">

        <div class="related-heading">

            <span class="related-badge">

                <i class="ri-book-open-line"></i>

                Continue Reading

            </span>

            <h2>

                Explore More Blogs

            </h2>

            <p>

                Discover more expert insights, event planning ideas, catering tips,
                wedding inspiration, photography trends, and useful guides from our
                latest blog collection.

            </p>

        </div>

        <div class="related-blog-grid">

            @foreach($relatedBlogs as $related)

            <article class="related-blog-card">

                <div class="related-blog-image">

                    <a href="{{ route('blog.show',$related->slug) }}">

                        <img src="{{ asset($related->image) }}"
                             alt="{{ $related->title }}">

                    </a>

                </div>

                <div class="related-blog-content">

                    <div class="related-blog-date">

                        <i class="ri-calendar-line"></i>

                        {{ \Carbon\Carbon::parse($related->publish_date)->format('d M Y') }}

                    </div>

                    <h3>

                        <a href="{{ route('blog.show',$related->slug) }}">

                            {{ $related->title }}

                        </a>

                    </h3>

                    <p>

                        {{ \Illuminate\Support\Str::limit(strip_tags($related->short_description),120) }}

                    </p>

                    <a href="{{ route('blog.show',$related->slug) }}"
                       class="read-more-btn">

                        Read Full Article

                        <i class="ri-arrow-right-line"></i>

                    </a>

                </div>

            </article>

            @endforeach

        </div>

    </div>

</section>

</body>

@endsection