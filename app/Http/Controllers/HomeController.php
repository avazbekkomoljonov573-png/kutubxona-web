<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
 public function index()
{
    // strtolower() yordamida 'Admin' yoki 'ADMIN' bo'lsa ham 'admin' qilib tekshiramiz
    if (strtolower(auth()->user()->rol) === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return view('home');
}
}