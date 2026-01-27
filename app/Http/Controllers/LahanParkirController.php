<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LahanParkir;

class LahanParkirController extends Controller
{
    public function index()
    {
        $lahan = LahanParkir::all();
        return view('lahan.index', compact('lahan'));
    }

    public function updateStatus(Request $request)
    {
        LahanParkir::where('id', $request->lahan_id)
            ->update([
                'status' => $request->status
            ]);

        return response()->json([
            'message' => 'Status lahan diperbarui'
        ], 200);
    }
}
