<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\FacilityService;

class FacilityController extends Controller
{
    public function __construct(protected FacilityService $facilityService) {}

    public function index()
    {
        $facilities = $this->facilityService->getActive([
            'id',
            'image_path',
            'name',
            'caption',
            'description',
            'location',
            'sort_order',
        ]);

        return view('frontend.facilities.index', compact('facilities'));
    }
}
