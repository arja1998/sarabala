<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\BanquetController;
use App\Http\Controllers\Admin\WhyChooseController;
use App\Http\Controllers\Admin\WhyChooseFeatureController;
use App\Http\Controllers\Admin\TestimonialSectionController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BlogSectionController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\FaqSectionController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Frontend\EnquiryController as Frontenquiryconroller;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ServicePageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceImageController;
use App\Http\Controllers\Admin\BanquetPageController;
use App\Http\Controllers\Admin\BanquetPageImageController;
use App\Http\Controllers\Admin\BanquetPackageController;
use App\Http\Controllers\Admin\BanquetPackageItemController;
use App\Http\Controllers\Admin\BanquetDetailSectionController;
use App\Http\Controllers\Admin\BanquetDetailItemController;
use App\Http\Controllers\Admin\FloristPageController;
use App\Http\Controllers\Frontend\BanquetController as Frontbanquetcontroller;
use App\Http\Controllers\Admin\FloristServiceController;
use App\Http\Controllers\Admin\FloristServiceImageController;
use App\Http\Controllers\Frontend\FloristController;
use App\Http\Controllers\Admin\PanjikaController;
use App\Http\Controllers\Admin\PanjikaImageController;
use App\Http\Controllers\Admin\PanjikaMonthController;
use App\Http\Controllers\Admin\PanjikaMonthItemController;
use App\Http\Controllers\Frontend\PanjikaController as FrontpanjikaController;
use App\Http\Controllers\Frontend\ContactEnquiryController as FrontContactEnquiryController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\MakeupContentController;
use App\Http\Controllers\Admin\MakeupImageController;
use App\Http\Controllers\Admin\MakeupPortfolioController;
use App\Http\Controllers\Frontend\MakeupController;
use App\Http\Controllers\Admin\MakeupServiceController;
use App\Http\Controllers\Admin\MakeupPackageController;
use App\Http\Controllers\Admin\MakeupPackageItemController;
use App\Http\Controllers\Admin\PhotographyCategoryController;
use App\Http\Controllers\Admin\PhotographySliderController;
use App\Http\Controllers\Admin\PhotographyImportController;
use App\Http\Controllers\Admin\PhotographyCategoryPackageController;
use App\Http\Controllers\Frontend\PhotographyController;
use App\Http\Controllers\Admin\CateringCategoryController;
use App\Http\Controllers\Admin\CateringImportController;
use App\Http\Controllers\Frontend\CateringController;
use App\Http\Controllers\Frontend\BookingController as FrontBookingController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Frontend\BlogController as FrontBlogController;
use App\Http\Controllers\Admin\AuthController;






Route::get('/booking', [FrontBookingController::class, 'index'])
    ->name('booking');

Route::post('/booking', [FrontBookingController::class, 'store'])
    ->name('booking.store');

Route::get('/catering/{slug}', [CateringController::class, 'show'])
    ->name('frontend.catering.show');




Route::get('/makeup', [MakeupController::class, 'index'])->name('makeup');

Route::get(
    '/photography/{slug}',
    [PhotographyController::class, 'show']
)->name('photography.show');


Route::view('/contact', 'frontend.contact')->name('contact');

Route::post('/contact-enquiry', [FrontContactEnquiryController::class, 'store'])
    ->name('contact.enquiry.store');
Route::get(
    '/florist',
    [FloristController::class, 'index']
)->name('florist');

Route::get('/panjika/{slug}', [FrontpanjikaController::class, 'show'])
    ->name('panjika.show');



/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/




Route::get('/blogs/{slug}', [FrontBlogController::class, 'show'])
    ->name('blog.show');

Route::get('/',[HomeController::class,'index'])->name('home');
Route::post('/enquiry', [Frontenquiryconroller::class,'store'])
    ->name('enquiry.store');

Route::get('/services',[HomeController::class,'services'])
    ->name('services');

Route::get(
    '/banquet/{slug}',
    [FrontBanquetController::class,'show']
)->name('banquet.show');


Route::post('/contact-enquiry', [FrontContactEnquiryController::class, 'store'])
    ->name('contact.enquiry.store');

Route::get('/booking/subcategories', [FrontBookingController::class, 'getSubCategories'])
    ->name('booking.subcategories');

Route::get('/booking/packages', [FrontBookingController::class, 'getPackages'])
    ->name('booking.packages');
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

     Route::get('/', [AuthController::class, 'loginForm'])
        ->name('admin.login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');

    Route::middleware('admin')->group(function () {

        Route::get('/dashboard
        ', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('admin.logout');

        Route::get('/bookings', [BookingController::class, 'index'])
        ->name('admin.bookings.index');

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('admin.bookings.show');

    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->name('admin.bookings.status');

    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])
        ->name('admin.bookings.destroy');



        // Route::get('/dashboard', [DashboardController::class, 'index'])
        // ->name('dashboard');

    Route::resource('hero-sliders',HeroSliderController::class);

    Route::resource('abouts', AboutController::class);

Route::resource('catering/category', CateringCategoryController::class);

    Route::get(
    'catering/import',
    [CateringImportController::class, 'index']
)->name('admin.catering.import.index');

Route::post(
    'catering/import',
    [CateringImportController::class, 'import']
)->name('admin.catering.import.store');

    Route::resource('banquets', BanquetController::class);

    Route::resource('why-chooses', WhyChooseController::class);
    Route::resource('why-choose-features', WhyChooseFeatureController::class);

    Route::resource('testimonial-sections', TestimonialSectionController::class);

    Route::resource('testimonials', TestimonialController::class);

    Route::resource('blog-sections', BlogSectionController::class);

    Route::resource('blogs', BlogController::class);

   Route::post('/ckeditor/upload', [BlogController::class, 'upload'])
    ->name('ckeditor.upload');

    Route::resource('faq-sections', FaqSectionController::class);

    Route::resource('faqs', FaqController::class);
    Route::resource('enquiries', EnquiryController::class)
    ->only(['index','show','destroy']);


    Route::get('/service-page', [ServicePageController::class, 'edit'])
    ->name('service-page.edit');

    Route::put('/service-page', [ServicePageController::class, 'update'])
    ->name('service-page.update');

    Route::resource('services', ServiceController::class);

    Route::get('/makeup-content', [MakeupContentController::class, 'edit'])
    ->name('admin.makeup.content.edit');

Route::post('/makeup-content', [MakeupContentController::class, 'update'])
    ->name('admin.makeup.content.update');
    
Route::resource(
    'makeup-packages',
    MakeupPackageController::class
)->names('admin.makeup-packages');

Route::resource(
    'makeup-images',
    MakeupImageController::class
)->names('admin.makeup-images');

Route::resource(
    'makeup-portfolios',
    MakeupPortfolioController::class
)->names('admin.makeup-portfolios');

Route::resource(
    'makeup-services',
    MakeupServiceController::class
)->names('admin.makeup-services');

Route::resource(
    'makeup-package-items',
    MakeupPackageItemController::class
)->names('admin.makeup-package-items');

    Route::prefix('services/{service}')->group(function () {

    Route::get('/images', [ServiceImageController::class, 'index'])
        ->name('services.images.index');

    Route::get('/images/create', [ServiceImageController::class, 'create'])
        ->name('services.images.create');

    Route::post('/images', [ServiceImageController::class, 'store'])
        ->name('services.images.store');

    Route::get('/images/{image}/edit', [ServiceImageController::class, 'edit'])
        ->name('services.images.edit');

    Route::put('/images/{image}', [ServiceImageController::class, 'update'])
        ->name('services.images.update');

    Route::delete('/images/{image}', [ServiceImageController::class, 'destroy'])
        ->name('services.images.destroy');

});


    Route::get(
        '/contact-enquiries',
        [ContactEnquiryController::class, 'index']
    )->name('contact-enquiries.index');

    Route::get(
        '/contact-enquiries/{contactEnquiry}',
        [ContactEnquiryController::class, 'show']
    )->name('contact-enquiries.show');

    Route::delete(
        '/contact-enquiries/{contactEnquiry}',
        [ContactEnquiryController::class, 'destroy']
    )->name('contact-enquiries.destroy');
Route::resource('banquet-pages', BanquetPageController::class);
Route::prefix('banquet-pages/{banquetPage}')->group(function () {

    Route::get('/images', [BanquetPageImageController::class, 'index'])
        ->name('banquet-pages.images.index');

    Route::get('/images/create', [BanquetPageImageController::class, 'create'])
        ->name('banquet-pages.images.create');

    Route::post('/images', [BanquetPageImageController::class, 'store'])
        ->name('banquet-pages.images.store');

    Route::get('/images/{image}/edit', [BanquetPageImageController::class, 'edit'])
        ->name('banquet-pages.images.edit');

    Route::put('/images/{image}', [BanquetPageImageController::class, 'update'])
        ->name('banquet-pages.images.update');

    Route::delete('/images/{image}', [BanquetPageImageController::class, 'destroy'])
        ->name('banquet-pages.images.destroy');

});
Route::prefix('banquet-pages/{banquetPage}')->group(function(){

    Route::get('/packages',[BanquetPackageController::class,'index'])
        ->name('banquet-packages.index');

    Route::get('/packages/create',[BanquetPackageController::class,'create'])
        ->name('banquet-packages.create');

    Route::post('/packages',[BanquetPackageController::class,'store'])
        ->name('banquet-packages.store');

    Route::get('/packages/{package}/edit',[BanquetPackageController::class,'edit'])
        ->name('banquet-packages.edit');

    Route::put('/packages/{package}',[BanquetPackageController::class,'update'])
        ->name('banquet-packages.update');

    Route::delete('/packages/{package}',[BanquetPackageController::class,'destroy'])
        ->name('banquet-packages.destroy');

});
Route::prefix('packages/{package}')->group(function(){

    Route::get('/items',[BanquetPackageItemController::class,'index'])
        ->name('package-items.index');

    Route::get('/items/create',[BanquetPackageItemController::class,'create'])
        ->name('package-items.create');

    Route::post('/items',[BanquetPackageItemController::class,'store'])
        ->name('package-items.store');

    Route::get('/items/{item}/edit',[BanquetPackageItemController::class,'edit'])
        ->name('package-items.edit');

    Route::put('/items/{item}',[BanquetPackageItemController::class,'update'])
        ->name('package-items.update');

    Route::delete('/items/{item}',[BanquetPackageItemController::class,'destroy'])
        ->name('package-items.destroy');

});
Route::prefix('banquet-pages/{banquetPage}')->group(function(){

    Route::get('/detail-sections',[BanquetDetailSectionController::class,'index'])
        ->name('detail-sections.index');

    Route::get('/detail-sections/create',[BanquetDetailSectionController::class,'create'])
        ->name('detail-sections.create');

    Route::post('/detail-sections',[BanquetDetailSectionController::class,'store'])
        ->name('detail-sections.store');

    Route::get('/detail-sections/{section}/edit',[BanquetDetailSectionController::class,'edit'])
        ->name('detail-sections.edit');

    Route::put('/detail-sections/{section}',[BanquetDetailSectionController::class,'update'])
        ->name('detail-sections.update');

    Route::delete('/detail-sections/{section}',[BanquetDetailSectionController::class,'destroy'])
        ->name('detail-sections.destroy');

});
Route::prefix('detail-sections/{section}')->group(function(){

    Route::get('/items',[BanquetDetailItemController::class,'index'])
        ->name('detail-items.index');

    Route::get('/items/create',[BanquetDetailItemController::class,'create'])
        ->name('detail-items.create');

    Route::post('/items',[BanquetDetailItemController::class,'store'])
        ->name('detail-items.store');

    Route::get('/items/{item}/edit',[BanquetDetailItemController::class,'edit'])
        ->name('detail-items.edit');

    Route::put('/items/{item}',[BanquetDetailItemController::class,'update'])
        ->name('detail-items.update');

    Route::delete('/items/{item}',[BanquetDetailItemController::class,'destroy'])
        ->name('detail-items.destroy');

});
Route::prefix('photography')->name('photography.')->group(function () {

    Route::get('/', function () {
    return view('admin.photography.index');
    })->name('index');

    Route::resource('sliders', PhotographySliderController::class)
    ->except('show');

    Route::resource('categories', PhotographyCategoryController::class)
        ->except('show');

        Route::get(
    'import',
    [PhotographyImportController::class,'index']
)->name('import.index');

Route::post(
    'preview',
    [PhotographyImportController::class,'preview']
)->name('import.preview');

Route::post(
    'store',
    [PhotographyImportController::class,'store']
)->name('import.store');

Route::prefix('categories/{category}/packages')->name('category-packages.')->group(function () {

    Route::get(
        '/',
        [PhotographyCategoryPackageController::class, 'edit']
    )->name('edit');

    Route::post(
        '/',
        [PhotographyCategoryPackageController::class, 'update']
    )->name('update');



});

});

Route::get(
    '/florist-page',
    [FloristPageController::class, 'edit']
)->name('admin.florist-page.edit');

Route::post(
    '/florist-page',
    [FloristPageController::class, 'update']
)->name('admin.florist-page.update');

Route::resource(

    'florist-services',

    FloristServiceController::class

);
Route::prefix('florist-services/{service}/images')
    ->name('admin.florist.images.')
    ->group(function () {

        Route::get('/', [FloristServiceImageController::class,'index'])->name('index');

        Route::get('/create', [FloristServiceImageController::class,'create'])->name('create');

        Route::post('/', [FloristServiceImageController::class,'store'])->name('store');

        Route::get('/{image}/edit', [FloristServiceImageController::class,'edit'])->name('edit');

        Route::put('/{image}', [FloristServiceImageController::class,'update'])->name('update');

        Route::delete('/{image}', [FloristServiceImageController::class,'destroy'])->name('destroy');

    });

     Route::resource('panjikas', PanjikaController::class);

     Route::get(
    'panjikas/{panjika}/images',
    [PanjikaImageController::class, 'index']
)->name('panjika.images.index');

Route::post(
    'panjikas/{panjika}/images',
    [PanjikaImageController::class, 'store']
)->name('panjika.images.store');

Route::delete(
    'panjikas/{panjika}/images/{image}',
    [PanjikaImageController::class, 'destroy']
)->name('panjika.images.destroy');

Route::get(
    'panjikas/{panjika}/months',
    [PanjikaMonthController::class, 'index']
)->name('panjika.months.index');

Route::post(
    'panjikas/{panjika}/months',
    [PanjikaMonthController::class, 'store']
)->name('panjika.months.store');

Route::put(
    'panjikas/{panjika}/months/{month}',
    [PanjikaMonthController::class, 'update']
)->name('panjika.months.update');

Route::delete(
    'panjikas/{panjika}/months/{month}',
    [PanjikaMonthController::class, 'destroy']
)->name('panjika.months.destroy');


Route::get(
    'panjikas/{panjika}/months/{month}/items',
    [PanjikaMonthItemController::class,'index']
)->name('panjika.month.items.index');

Route::post(
    'panjikas/{panjika}/months/{month}/items',
    [PanjikaMonthItemController::class,'store']
)->name('panjika.month.items.store');

Route::put(
    'panjikas/{panjika}/months/{month}/items/{item}',
    [PanjikaMonthItemController::class,'update']
)->name('panjika.month.items.update');

Route::delete(
    'panjikas/{panjika}/months/{month}/items/{item}',
    [PanjikaMonthItemController::class,'destroy']
)->name('panjika.month.items.destroy');

});
});

