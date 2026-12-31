<?php

namespace App\Http\Controllers;

use App\Models\UserEntitlement;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $entitlements = UserEntitlement::query()
            ->where('user_id', $request->user()->id)
            ->activeNow()
            ->with(['product.productable', 'order'])
            ->latest()
            ->get();

        return view('library.index', compact('entitlements'));
    }
}
