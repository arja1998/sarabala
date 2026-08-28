<!DOCTYPE html>
<html lang="en">

@include('admin.partials.head')

<body>

    <div class="wrapper">

        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Main Content --}}
        <div class="main">

            {{-- Navbar --}}
            @include('admin.partials.navbar')

            {{-- Page Content --}}
            <div class="page">

                @yield('content')

            </div>

            {{-- Footer --}}
            @include('admin.partials.footer')

        </div>

    </div>

    {{-- Scripts --}}
    @include('admin.partials.scripts')

</body>

</html>