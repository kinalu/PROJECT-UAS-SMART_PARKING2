<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Parking;
use Carbon\Carbon;

class ParkingController extends Controller
{
    // =========================
    // 🖥️ VIEW DATA PARKING
    // =========================
    public function index()
    {
        $parkings = Parking::orderBy('id', 'desc')->get();
        return view('parking.index', compact('parkings'));
    }

    public function data()
    {
        return Parking::with('lahan')
            ->orderBy('id', 'desc')
            ->get();
    }


    public function masuk(Request $request)
    {
        Log::info('DATA MASUK:', $request->all());

        if (!$request->rfid_uid) {
            return response()->json(['error' => 'RFID UID kosong'], 400);
        }

        Parking::create([
            'rfid_uid'    => $request->rfid_uid,
            'lahan_id'    => 1,
            'waktu_masuk' => now(),
            'status'      => 'MASUK'
        ]);

        return response()->json(['message' => 'Mobil masuk']);
    }


    // =========================
    // 🚙 MOBIL KELUAR (API)
    // =========================
    public function keluar(Request $request)
    {
        if (!$request->rfid_uid) {
            return response()->json(['error' => 'RFID UID kosong'], 400);
        }

        $parkir = Parking::where('rfid_uid', $request->rfid_uid)
            ->whereNull('waktu_keluar')
            ->first();

        if (!$parkir) {
            return response()->json(['message' => 'Data parkir tidak ditemukan'], 404);
        }

        $waktuKeluar = now();

        // ⏱️ HITUNG MENIT (BULAT KE ATAS)
        $durasiMenit = ceil(
            $parkir->waktu_masuk->diffInSeconds($waktuKeluar) / 60
        );

        // 💰 TARIF FIX
        $tarif = $durasiMenit * 2000;

        $parkir->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_menit' => $durasiMenit,
            'tarif'        => $tarif,
            'status'       => 'KELUAR'
        ]);

        return response()->json([
            'message' => 'Mobil keluar',
            'durasi'  => $durasiMenit . ' menit',
            'tarif'   => $tarif
        ]);
    }
}
