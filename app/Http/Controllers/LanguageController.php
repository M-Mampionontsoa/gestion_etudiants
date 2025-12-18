<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (in_array($locale, ['fr', 'en'])) {
            session(['locale' => $locale]);
            return back()->withCookie(cookie('locale', $locale, 43200)); // 30 jours
        }
        return back();
    }
}