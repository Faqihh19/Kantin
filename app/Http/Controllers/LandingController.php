<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\JsonResponse;

class LandingController extends Controller
{
    public function index()
    {
        $menus = Menu::where('is_active', true)->orderBy('name')->take(6)->get();

        return view('landing', compact('menus'));
    }

    public function orderPage()
    {
        $menus = Menu::where('is_active', true)->orderBy('name')->get();

        return view('order', compact('menus'));
    }

    public function menus(): JsonResponse
    {
        $menus = Menu::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return response()->json($menus);
    }
}
