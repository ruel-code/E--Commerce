<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Demo placeholder - project ini belum punya model/DB untuk settings
        return view('admin.settings.index');
    }
}

