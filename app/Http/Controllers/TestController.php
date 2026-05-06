<?php

namespace App\Http\Controllers;

class TestController extends Controller
{
    public function list()
    {
        return response()->json([
            'success' => true,
            'message' => 'Test controller works!',
            'agencies' => \App\Models\Agency::select('id', 'name')->get()
        ]);
    }
}
