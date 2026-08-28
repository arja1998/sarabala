<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CateringCategory;
use App\Models\CateringPackage;
use App\Models\CateringPackageItem;
use App\Models\CateringPackagePrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CateringImportController extends Controller
{
    public function index()
    {
        return view('admin.catering.import.index');
    }

    public function import(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $request->validate([
            'csv_file' => 'required|mimes:csv,txt',
        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Delete Previous Imported Data
            |--------------------------------------------------------------------------
            */

            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            CateringPackagePrice::truncate();
            CateringPackageItem::truncate();
            CateringPackage::truncate();

            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            /*
            |--------------------------------------------------------------------------
            | Open CSV
            |--------------------------------------------------------------------------
            */

            $file = fopen(
                $request->file('csv_file')->getRealPath(),
                'r'
            );

            // Skip Header
            fgetcsv($file);

            /*
            |--------------------------------------------------------------------------
            | Price Columns
            |--------------------------------------------------------------------------
            */

            $priceColumns = [

                3  => '20-29',
                4  => '30-39',
                5  => '40-49',
                6  => '50-59',
                7  => '60-69',
                8  => '70-79',
                9  => '80-89',
                10 => '90-99',
                11 => '100-125',
                12 => '126-150',
                13 => '151-175',
                14 => '176-200',
                15 => '201-250',
                16 => '251-300',
                17 => '301-350',
                18 => '351-400',
                19 => '401-500',
                20 => '500>',
            ];

            /*
            |--------------------------------------------------------------------------
            | Cache Arrays
            |--------------------------------------------------------------------------
            */

            $categoryCache = [];
            $packageCache = [];

            /*
            |--------------------------------------------------------------------------
            | Read CSV
            |--------------------------------------------------------------------------
            */

            while (($row = fgetcsv($file)) !== false) {

                if (empty($row[0]) || empty($row[1])) {
                    continue;
                }

                $occasion = trim($row[0]);

                $packageName = trim($row[1]);

                $menuItem = trim(
                    preg_replace(
                        '/[^\PC\s]/u',
                        '',
                        $row[2] ?? ''
                    )
                );

                $menuItem = str_replace(
                    "\xC2\xA0",
                    ' ',
                    $menuItem
                );

                /*
                |--------------------------------------------------------------------------
                | Category
                |--------------------------------------------------------------------------
                */

                if (!isset($categoryCache[$occasion])) {

                    $categoryCache[$occasion] = CateringCategory::firstOrCreate(

                        [
                            'title' => $occasion
                        ],

                        [
                            'slug' => Str::slug($occasion),
                            'status' => 1,
                            'sort_order' => 0,
                        ]

                    );
                }

                $category = $categoryCache[$occasion];

                /*
                |--------------------------------------------------------------------------
                | Package
                |--------------------------------------------------------------------------
                */

                $packageKey = $category->id . '_' . $packageName;

                if (!isset($packageCache[$packageKey])) {

                    $packageCache[$packageKey] = CateringPackage::firstOrCreate(

                        [
                            'catering_category_id' => $category->id,
                            'package_name' => $packageName,
                        ],

                        [
                            'sort_order' => 0,
                            'status' => 1,
                        ]

                    );
                }

                $package = $packageCache[$packageKey];

                /*
                |--------------------------------------------------------------------------
                | Package Item
                |--------------------------------------------------------------------------
                */

                if (!empty($menuItem)) {

                    CateringPackageItem::firstOrCreate(

                        [
                            'catering_package_id' => $package->id,
                            'item_name' => $menuItem,
                        ],

                        [
                            'sort_order' => 0,
                        ]

                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Prices
                |--------------------------------------------------------------------------
                */

                foreach ($priceColumns as $index => $guestRange) {

                    if (!isset($row[$index]) || trim($row[$index]) == '') {
                        continue;
                    }

                    $price = preg_replace(
                        '/[^0-9.]/',
                        '',
                        $row[$index]
                    );

                    if ($price == '') {
                        continue;
                    }

                    CateringPackagePrice::firstOrCreate(

                        [
                            'catering_package_id' => $package->id,
                            'guest_range' => $guestRange,
                        ],

                        [
                            'price' => $price,
                            'sort_order' => 0,
                        ]

                    );
                }
                        }

            fclose($file);

            DB::commit();

            return back()->with(
                'success',
                'CSV Imported Successfully.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );

        }
    }
}
        