<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;


class PageController extends Controller
{
    public function aboutView()
    {
        return view('pages.aboutus');
    }

    public function contactView()
    {
        return view('pages.contactus');
    }
}
