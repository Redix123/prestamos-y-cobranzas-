<?php

namespace App\Http\Controllers;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:settings.view');
    }

    public function index()
    {
        return view('settings.index');
    }
}