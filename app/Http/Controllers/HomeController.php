<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Charts\InvoicesChart;
use App\Charts\InvoicesStatusChart;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(InvoicesChart $chart,InvoicesStatusChart $statuschart)
    {
        return view('home', [
            'invoicesChart' => $chart->build(),'invoicesstatuschart'=> $statuschart->build()
        ]);
    }
}
