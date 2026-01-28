<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Parking;
use App\Models\LahanParkir;
use Exception;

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

    // =========================
    // 🚗 MOBIL MASUK (API)
    // =========================
    public function masuk(Request $request)
    {
        Log::info('DATA MASUK:', $request->all());

        if (!$request->rfid_uid) {
            Log::warning('RFID UID kosong');
            return response()->json(['error' => 'RFID UID kosong'], 400);
        }

        try {
            $lahan = LahanParkir::find(1);
            if (!$lahan) {
                Log::warning('Lahan ID 1 tidak ditemukan');
                return response()->json(['error' => 'Lahan ID 1 tidak ditemukan'], 400);
            }

            $parking = Parking::create([
                'rfid_uid'      => $request->rfid_uid,
                'nama_pengguna' => $request->nama_pengguna ?? 'Unknown',
                'lahan_id'      => 1,
                'waktu_masuk'   => now(),
                'status'        => 'MASUK'
            ]);

            Log::info('INSERT SUCCESS:', [
                'id' => $parking->id,
                'rfid_uid' => $parking->rfid_uid,
                'nama_pengguna' => $parking->nama_pengguna
            ]);

            return response()->json([
                'message' => 'Mobil masuk',
                'data'    => $parking
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error insert Parking: ' . $e->getMessage());
            return response()->json([
                'error'   => 'Gagal insert data Parking',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // =========================
    // 🚙 MOBIL KELUAR (API)
    // =========================
    public function keluar(Request $request)
    {
        if (!$request->rfid_uid) {
            Log::warning('RFID UID kosong untuk keluar');
            return response()->json(['error' => 'RFID UID kosong'], 400);
        }

        try {
            $parkir = Parking::where('rfid_uid', $request->rfid_uid)
                ->whereNull('waktu_keluar')
                ->first();

            if (!$parkir) {
                Log::warning('Data parkir tidak ditemukan untuk UID: ' . $request->rfid_uid);
                return response()->json(['message' => 'Data parkir tidak ditemukan'], 404);
            }

            $waktuKeluar = now();
            $durasiMenit = ceil($parkir->waktu_masuk->diffInSeconds($waktuKeluar) / 60);
            $tarif = $durasiMenit * 2000;

            $parkir->update([
                'waktu_keluar' => $waktuKeluar,
                'durasi_menit' => $durasiMenit,
                'tarif'        => $tarif,
                'status'       => 'KELUAR'
            ]);

            Log::info('UPDATE SUCCESS:', [
                'id' => $parkir->id,
                'rfid_uid' => $parkir->rfid_uid,
                'status' => 'KELUAR'
            ]);

            return response()->json([
                'message' => 'Mobil keluar',
                'durasi'  => $durasiMenit . ' menit',
                'tarif'   => $tarif,
                'data'    => $parkir
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error update Parking: ' . $e->getMessage());
            return response()->json([
                'error'   => 'Gagal update data Parking',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
