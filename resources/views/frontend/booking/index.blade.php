@extends('frontend.layouts.app')

@section('title', 'Book Your Event')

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

        <div class="max-w-7xl mx-auto text-center space-y-4 lg:space-y-8">

            <h1 class="text-4xl lg:text-6xl font-bold">
                Make a Reservation
            </h1>

            <p class="max-w-3xl mx-auto">
                Fill in your event details below and reserve your preferred catering package.
                Our team will contact you shortly to confirm your booking.
            </p>

        </div>

    </div>

</section>


<section class="pb-20">

    <div class="max-w-5xl mx-auto">

        <div class="booking-card">

<form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <!-- ===================== -->
    <!-- Select Experience -->
    <!-- ===================== -->

    <div class="booking-section">

        <h3>Select Your Experience</h3>

        <div class="booking-grid">

            <div class="form-group">

                <label>Service Category</label>

<select
    name="service_category"
    id="service_category"
    class="form-control">

    <option value="">Select Service</option>

    <option value="catering">
        Catering
    </option>

    <option value="photography">
        Photography
    </option>

    <option value="services">
    Services
    </option>

    <option value="florist">
    Florist
    </option>

    <option value="makeup">
    Makeup
    </option>
   

</select>

<input
    type="hidden"
    id="subcategory_id"
    name="subcategory_id">

            </div>

            <div class="form-group">

                <label>Sub Category</label>

<select
    name="sub_category"
    id="sub_category"
    class="form-control">

    <option value="">

        Select Sub Category

    </option>

</select>

            </div>

            <div class="form-group">

<div class="col-md-6" id="package_wrapper">

    <label class="form-label">Package</label>

    <select
        name="package_name"
        id="package_name"
        class="form-control">

        <option value="">Select Package</option>

    </select>

</div>

            </div>

            <div class="form-group">

                <label>Event Date</label>

                <input
                    type="date"
                    name="event_date"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Preferred Time</label>

                <input
                    type="time"
                    name="event_time"
                    class="form-control">

            </div>

        </div>

    </div>



    <!-- ===================== -->
    <!-- Guest Information -->
    <!-- ===================== -->

    <div class="booking-section">

        <h3>Guest Information</h3>

        <div class="booking-grid">

            <div class="form-group two-column">

                <label>Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    placeholder="Primary Guest Name">

            </div>

            <div class="form-group">

                <label>Phone No.</label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    placeholder="+91">

            </div>

            <div class="form-group">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="guest@email.com">

            </div>

            <div class="form-group full-width">

                <label>Permanent Address</label>

                <textarea
                    name="address"
                    rows="4"
                    class="form-control"
                    placeholder="Full Address"></textarea>

            </div>

        </div>

    </div>



    <!-- ===================== -->
    <!-- Verification -->
    <!-- ===================== -->

    <div class="booking-section">

        <h3>Verification & Billing</h3>

        <div class="booking-grid">

            <div class="form-group">

                <label>Identity Proof</label>

                <input
                    type="file"
                    name="identity_proof"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>GST Billing Option</label>

                <div class="radio-group">

                    <label>

                        <input
                            type="radio"
                            name="gst_required"
                            value="1">

                        Required

                    </label>

                    <label>

                        <input
                            type="radio"
                            name="gst_required"
                            value="0"
                            checked>

                        Not Required

                    </label>

                </div>

            </div>

        </div>

    </div>



    <!-- ===================== -->
    <!-- Submit -->
    <!-- ===================== -->

    <div class="booking-footer">

        <label class="checkbox">

            <input
                type="checkbox"
                name="terms"
                required>

            I agree to the

            <a href="">

                Terms & Conditions

            </a>

        </label>

        <button
            type="submit"
            class="booking-btn">

            Confirm Reservation

        </button>

    </div>

</form>

        </div>

    </div>

</section>

<script>
window.addEventListener("load", function () {

    console.log("Booking JS Loaded");

    // ============================
    // Preselected values from URL
    // ============================
    const preselectedService = "{{ request('service_category') }}";
    const preselectedSubCategory = "{{ request('sub_category') }}";
    const preselectedPackage = "{{ request('package_name') }}";

    // ============================
    // Service Change
    // ============================
    $('#service_category').on('change', function () {

        let service = $(this).val();

        // Reset fields
        $('#sub_category').html('<option value="">Loading...</option>');
        $('#package_name').html('<option value="">Select Package</option>');
        $('#subcategory_id').val('');

        // Hide package for Services & Florist
        if (service == 'services' || service == 'florist') {
            $('#package_wrapper').hide();
        } else {
            $('#package_wrapper').show();
        }

        if (service == '') {
            $('#sub_category').html('<option value="">Select Sub Category</option>');
            $('#package_name').html('<option value="">Select Package</option>');
            $('#package_wrapper').show();
            return;
        }

        $.ajax({
            url: "{{ route('booking.subcategories') }}",
            type: "GET",
            data: {
                service: service
            },
            success: function (response) {

                let html = '<option value="">Select Sub Category</option>';

                $.each(response, function (index, item) {

                    html += '<option value="' + item.title + '" data-id="' + item.id + '">' + item.title + '</option>';

                });

                $('#sub_category').html(html);

                // Auto select sub category
                if (preselectedSubCategory != '') {
                    $('#sub_category')
                        .val(preselectedSubCategory)
                        .trigger('change');
                }

            }
        });

    });

    // ============================
    // Sub Category Change
    // ============================
    $('#sub_category').on('change', function () {

        let service = $('#service_category').val();

        let id = $(this).find(':selected').data('id');

        $('#subcategory_id').val(id);

        // No package for Services & Florist
        if (service == 'services' || service == 'florist') {
            return;
        }

        $('#package_name').html('<option value="">Loading...</option>');

        if (id == '' || id == undefined) {
            $('#package_name').html('<option value="">Select Package</option>');
            return;
        }

        $.ajax({
            url: "{{ route('booking.packages') }}",
            type: "GET",
            data: {
                service: service,
                subcategory: id
            },
            success: function (response) {

                let html = '<option value="">Select Package</option>';

                $.each(response, function (index, item) {

                    html += '<option value="' + item.package_name + '">' + item.package_name + '</option>';

                });

                $('#package_name').html(html);

                // Auto select package
                if (preselectedPackage != '') {
                    $('#package_name').val(preselectedPackage);
                }

            }
        });

    });

    // ============================
    // Auto Trigger on Page Load
    // ============================
    if (preselectedService != '') {

        $('#service_category')
            .val(preselectedService)
            .trigger('change');

    }

});
</script>

@endsection
