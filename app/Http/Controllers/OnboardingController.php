<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function nominas()
    {
        return view('web.onboarding.nominas');
    }
}
