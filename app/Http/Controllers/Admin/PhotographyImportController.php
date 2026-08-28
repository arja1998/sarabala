<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographyPackage;
use App\Models\PhotographyPackageFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhotographyImportController extends Controller
{
    /**
     * Show Import Page
     */
    public function index()
    {
        return view('admin.photography.import.index');
    }

    /**
     * Import CSV
     */
    public function store(Request $request)
    {
        $request->validate([
            'csv' => 'required|mimes:csv,txt',
        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Remove Previous Import
            |--------------------------------------------------------------------------
            */

            DB::table('photography_category_package')->delete();

            PhotographyPackageFeature::query()->delete();

            PhotographyPackage::query()->delete();
            /*
            |--------------------------------------------------------------------------
            | Read CSV
            |--------------------------------------------------------------------------
            */

            $file = fopen($request->file('csv')->getRealPath(), 'r');

            $rows = [];

            while (($data = fgetcsv($file, 10000, ",")) !== false) {
                $rows[] = $data;
            }

            fclose($file);

            $totalRows = count($rows);

            /*
            |--------------------------------------------------------------------------
            | Parse CSV
            |--------------------------------------------------------------------------
            */

            for ($i = 0; $i < $totalRows; $i++) {

                // B,C,D,E
                for ($col = 1; $col <= 4; $col++) {

                    if (!isset($rows[$i][$col])) {
                        continue;
                    }

                    $title = trim($rows[$i][$col]);

                    if ($title == '') {
                        continue;
                    }

                    if (stripos($title, 'Package-') !== false) {

                        $features = [];
                        $price = null;

                        $j = $i + 1;

                        while ($j < $totalRows) {

                            $value = trim($rows[$j][$col] ?? '');

                            if ($value == '') {
                                $j++;
                                continue;
                            }

                            // Stop if next package starts
                            if (stripos($value, 'Package-') !== false) {
                                break;
                            }

                            // Price
                            if (stripos($value, 'Rs.') !== false) {

                                $price = preg_replace('/[^0-9]/', '', $value);

                                break;
                            }

                            // Feature
                            $features[] = $value;

                            $j++;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Save Package
                        |--------------------------------------------------------------------------
                        */

                        $package = PhotographyPackage::create([

                            'package_name' => $title,

                            'price' => $price,

                            'sort_order' => 0,

                            'status' => 1,

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Save Features
                        |--------------------------------------------------------------------------
                        */

                        foreach ($features as $index => $feature) {

                            PhotographyPackageFeature::create([

                                'photography_package_id' => $package->id,

                                'feature' => $feature,

                                'sort_order' => $index + 1,

                            ]);

                        }

                    }

                }

            }

            DB::commit();

            return redirect()
                ->route('admin.photography.import.index')
                ->with('success', 'Photography packages imported successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withErrors([
                    'error' => $e->getMessage()
                ]);
        }
    }
}