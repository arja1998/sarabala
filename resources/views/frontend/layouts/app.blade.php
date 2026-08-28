<!DOCTYPE html>
<html lang="en">

@include('frontend.partials.head')

<body>



@yield('content')

@include('frontend.partials.footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="assets/js/scroller.js"></script>
    <!-- <script src="https://unpkg.com/lenis@1.3.11/dist/lenis.min.js"></script> -->
    <script>
        $('.hero-slider').slick({
            dots: false,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev"><i class="ri-arrow-left-line"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="ri-arrow-right-line"></i></button>',
            autoplay: false,
            autoplaySpeed: 3000,
            speed: 700,
            pauseOnHover: false,
            cssEase: 'cubic-bezier(0.22,1,0.36,1)'
        });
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
        $('.testi-slider').slick({
            slidesToShow: 2,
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

}; --}}
{{-- 
</script>
@endif

</body>

</html>