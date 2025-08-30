<?php

namespace App\Http\Controllers;

use App\Models\AgendaProceso;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function index()
    {
        return view('web.monitor.index');
    }
}
