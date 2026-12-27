<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Crop;
use App\Models\Field;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFarmers = Farmer::count();
        $totalCrops = Crop::count();
        $totalFields = Field::count();

        return view('dashboard', compact(
            'totalFarmers',
            'totalCrops',
            'totalFields'
        ));
    }
}