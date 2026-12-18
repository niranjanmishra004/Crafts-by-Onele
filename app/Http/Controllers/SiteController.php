<?php

namespace App\Http\Controllers;

use App\Support\ProductCatalog;
use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'featuredProducts' => ProductCatalog::featured(),
            'instaImages' => [
                '6add6a15fef9.webp',
                '2b38870e3f0f.webp',
                '117dddd1305f.webp',
                'b76dbdaed56a.webp',
                'b8748fd76642.webp',
                '847dd1bba235.webp',
            ],
        ]);
    }

    public function collection(): View
    {
        return view('collection', [
            'products' => ProductCatalog::all(),
        ]);
    }

    public function about(): View
    {
        return view('about', [
            'galleryImages' => [
                '567aa7bf3282.webp',
                '8a0231035895.webp',
                'e3f7cce4c969.webp',
                '8001d797f399.webp',
            ],
        ]);
    }

    public function customOrders(): View
    {
        return view('custom-orders');
    }

    public function contact(): View
    {
        return view('contact');
    }
}
