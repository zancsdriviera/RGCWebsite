<?php

namespace App\Http\Controllers;

use App\Models\CareerContent;
use App\Models\CareerPageSetting;

class CareerController extends Controller
{
    public function index()
    {
        $careers = CareerContent::orderBy('created_at', 'desc')->get();

        $careerSettings = CareerPageSetting::first();

        return view('careers', compact('careers', 'careerSettings'));
    }
}
