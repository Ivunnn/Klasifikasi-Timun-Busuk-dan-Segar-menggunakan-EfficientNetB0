<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CucumberInfo;
use Illuminate\Support\Facades\Http;

class CucumberController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function classify(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        // 1. Simpan file sementara
        $path = $request->file('image')->store('uploads', 'public');
        $fullPath = storage_path('app/public/' . $path);

        // 2. URL API BARU (Pintu Khusus tadi)
        $apiUrl = 'https://ivunnn-timun-classification.hf.space/predict';

        try {
            // 3. Kirim File sebagai Multipart (Bukan Base64)
            $response = Http::timeout(60)
                ->attach(
                    'file', // Harus 'file' sesuai parameter python: file: UploadFile
                    file_get_contents($fullPath), 
                    'timun.jpg'
                )
                ->post($apiUrl);
                
        } catch (\Exception $e) {
            return back()->withErrors(['image' => 'Error Koneksi: ' . $e->getMessage()]);
        }

        if (!$response->successful()) {
            return back()->withErrors([
                'image' => 'Server Error (' . $response->status() . '): ' . $response->body()
            ]);
        }

        // 4. Proses Hasil yang Simpel
        $json = $response->json();
        
        $prediction = $json['label'] ?? null; 
        $confidence = $json['confidence'] ?? 0;

        if (!$prediction) {
            return back()->withErrors(['image' => 'Respon AI tidak valid.']);
        }

        // Ambil info dari database
        $info = CucumberInfo::where('type', $prediction)->first();

        // Format tampilan persen
        $percent = number_format($confidence * 100, 1) . '%';
        $displayResult = ucfirst($prediction) . " ($percent)";

        return view('index', [
            'prediction'  => $displayResult,
            'title'       => optional($info)->title ?? 'Info tidak tersedia',
            'description' => optional($info)->description ?? '-',
            'imagePath'   => $path
        ]);
    }
}
