<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $settings = collect();

        if (Schema::hasTable('tabel_settings')) {
            $settings = Setting::all()->pluck('value', 'key');
        }

        return view('pendaftaran.welcome-psb', compact('settings'));
    }
}