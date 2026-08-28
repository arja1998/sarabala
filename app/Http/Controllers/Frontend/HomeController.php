<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use App\Models\About;
use App\Models\Banquet;
use App\Models\WhyChoose;
use App\Models\WhyChooseFeature;
use App\Models\TestimonialSection;
use App\Models\Testimonial;
use App\Models\BlogSection;
use App\Models\Blog;
use App\Models\FaqSection;
use App\Models\Faq;
use App\Models\Service;
use App\Models\ServicePage;






class HomeController extends Controller
{
    public function index()
    {

        $heroSliders = HeroSlider::where('status',1)
                        ->orderBy('serial')
                        ->get();

        $about = About::first();

        $banquets = Banquet::where('status',1)
                    ->orderBy('serial')
                    ->get();

        $whyChoose = WhyChoose::first();

        $whyChooseFeatures = WhyChooseFeature::where('status',1)
                    ->orderBy('serial')
                    ->get();

        $testimonialSection = TestimonialSection::first();

        $testimonials = Testimonial::where('status',1)
                ->orderBy('serial')
                ->get();
                
        $blogSection = BlogSection::first();

        $faqSection = FaqSection::first();

        $faqs = Faq::where('status',1)
            ->orderBy('serial')
            ->get();
        
        
       

        $blogs = Blog::where('status',1)
            ->orderBy('serial')
            ->take(4)
            ->get();
        return view('frontend.home',compact('heroSliders','about','banquets','whyChoose','whyChooseFeatures'
        ,'testimonials','testimonialSection','blogSection','blogs','faqs','faqSection'));

    }




public function services()
{
    $servicePage = ServicePage::first();

    $services = Service::with('images')
        ->where('status', 1)
        ->orderBy('serial')
        ->get();

    return view('frontend.services', compact(
        'servicePage',
        'services'
    ));
}


    }
