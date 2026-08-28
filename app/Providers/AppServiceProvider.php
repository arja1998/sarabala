<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\BanquetPage;
use App\Models\CateringCategory;
use App\Models\PhotographyCategory;

use Illuminate\Support\Facades\View;
use App\Models\Panjika;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    View::share(

        'banquetPages',

        BanquetPage::where('status',1)

            ->orderBy('serial')

            ->get()

    );
View::composer('*', function ($view) {

    $view->with(
        'panjikas',
        Panjika::where('status',1)
            ->orderBy('serial')
            ->get()
    );

});

    View::composer('*', function ($view) {

        $view->with(
            'photographyCategories',
            PhotographyCategory::where('status', 1)
                ->orderBy('sort_order')
                ->get()
        );

    });

View::composer('*', function ($view) {

    $view->with(
        'cateringCategories',
        CateringCategory::where('status', 1)
            ->orderBy('sort_order')
            ->get()
    );

});
    
}

}
