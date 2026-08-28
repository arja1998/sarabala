<aside class="sidebar">

    <!-- Logo -->

    <div class="logo">

        <a href="{{ route('admin.admin.dashboard') }}">

            <strong class="logo-text">Sarabala</strong>

        </a>

    </div>

    <!-- Menu -->

    <div class="menu">

        <ul>

            <li>

                <a href="{{ route('admin.hero-sliders.index') }}">

                    <i class="bi bi-images"></i>

                    <span>Hero Slider</span>

                </a>

            </li>

            <li class="nav-item">

    <a href="{{ route('admin.admin.bookings.index') }}"
       class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-calendar-check"></i>

        <p>

            Bookings

        </p>

    </a>

</li>

<li>

    <a href="{{ route('admin.abouts.index') }}">

        <i class="bi bi-info-circle-fill"></i>

        <span>About Us</span>

    </a>

</li>

<li>

    <a href="{{ route('admin.banquets.index') }}">

        <i class="bi bi-building"></i>

        <span>Banquets</span>

    </a>

</li>

<li>
    <a href="{{ route('admin.why-chooses.index') }}">
        <i class="bi bi-patch-question-fill"></i>
        <span>Why Choose Us</span>
    </a>
</li>

<li>
    <a href="{{ route('admin.why-choose-features.index') }}">
        <i class="bi bi-list-stars"></i>
        <span>Why Choose Features</span>
    </a>
</li>

<li>

    <a href="{{ route('admin.testimonial-sections.index') }}">

        <i class="bi bi-chat-left-text-fill"></i>

        <span>Testimonial Section</span>

    </a>

</li>

<li>

    <a href="{{ route('admin.testimonials.index') }}">

        <i class="bi bi-chat-square-quote-fill"></i>

        <span>Testimonials</span>

    </a>

</li>

<li>

    <a href="{{ route('admin.blog-sections.index') }}">

        <i class="bi bi-journal-text"></i>

        <span>Blog Section</span>

    </a>

</li>

<li>

    <a href="{{ route('admin.blogs.index') }}">

        <i class="bi bi-journal-richtext"></i>

        <span>Blogs</span>

    </a>

</li>

<li>
    <a href="{{ route('admin.faq-sections.index') }}">
        <i class="bi bi-question-circle"></i>
        <span>FAQ Section</span>
    </a>
</li>

<li>
    <a href="{{ route('admin.faqs.index') }}">
        <i class="bi bi-patch-question"></i>
        <span>FAQs</span>
    </a>
</li>

<li>

    <a href="{{ route('admin.enquiries.index') }}">

        <i class="bi bi-envelope-paper"></i>

        <span>Enquiries</span>

    </a>

</li>

<li>

    <a href="{{ route('admin.service-page.edit') }}">

        <i class="bi bi-layout-text-window"></i>

        <span>Service page Banner</span>

    </a>

</li>

<li>
    <a href="{{ route('admin.services.index') }}">
        <i class="bi bi-grid"></i>
        <span>Services</span>
    </a>
</li>

<li>

    <a href="{{ route('admin.banquet-pages.index') }}">

        <i class="bi bi-building"></i>

        <span>Banquet Pages</span>

    </a>

</li>

<li class="nav-item">

    <a class="nav-link"
       href="{{ route('admin.admin.florist-page.edit') }}">

        <i class="fas fa-palette"></i>

        <span>Florist Page</span>

    </a>

</li>

<li class="nav-item">

    <a class="nav-link"
       href="{{ route('admin.florist-services.index') }}">

        <i class="fas fa-spa"></i>

        <span>Florist Services</span>

    </a>

</li>
<li class="nav-item">
    <a href="{{ route('admin.panjikas.index') }}" class="nav-link">
        <i class="fas fa-calendar-alt"></i>
        <span>Panjika</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.contact-enquiries.index') }}"
       class="nav-link {{ request()->routeIs('admin.contact-enquiries.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-envelope"></i>
        <p>Contact Enquiries</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.admin.makeup.content.edit') }}" class="nav-link">
        <i class="fas fa-magic"></i>
        <span>Makeup Content</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.admin.makeup-images.index') }}" class="nav-link">
        <i class="fas fa-images"></i>
        <span>Makeup Slider</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.admin.makeup-portfolios.index') }}" class="nav-link">
        <i class="fas fa-images"></i>
        <span>Makeup Portfolio</span>
    </a>
</li>
<li class="nav-item">

    <a href="{{ route('admin.admin.makeup-services.index') }}" class="nav-link">

        <i class="fas fa-spa"></i>

        <span>Makeup Services</span>

    </a>

</li>
<li class="nav-item">

    <a href="{{ route('admin.admin.makeup-packages.index') }}" class="nav-link">

        <i class="fas fa-list"></i>

        <span>Makeup Packages</span>

    </a>

</li>

<li class="nav-item">
    <a href="{{ route('admin.admin.makeup-package-items.index') }}" class="nav-link">
        <i class="fas fa-tags"></i>
        <span>Package Items</span>
    </a>
</li>

<li class="nav-item">

    <a href="{{ route('admin.photography.index') }}"
       class="nav-link {{ request()->routeIs('admin.photography.*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-camera"></i>

        <p>Photography</p>

    </a>

</li>

<li class="nav-item">

    <a href="{{ route('admin.category.index') }}"
        class="nav-link">

        <i class="nav-icon fas fa-list"></i>

        <p>Catering Categories</p>

    </a>

</li>

<li class="nav-item">

    <a href="{{ route('admin.admin.catering.import.index') }}"
        class="nav-link">

        <i class="nav-icon fas fa-file-import"></i>

        <p>Import Catering CSV</p>

    </a>

</li>

        </ul>

    </div>

</aside>