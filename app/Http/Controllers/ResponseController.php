<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Response;
use App\Models\ResponseProgress;

class ResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $response = Response::with('report')->where('report_id', $id)->first();
        $responseProgress = ResponseProgress::where('report_id', $id)->get();
        return view('staff.response', compact('response', 'responseProgress'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($reportId)
    {
        $report = Report::with(['response', 'user'])->findOrFail($reportId); // Memuat relasi response
    
        // Ambil tanggapan pertama jika ada
        $response = $report->response()->first(); // Ambil tanggapan pertama
    
        // Jika ada histori, dekodekan JSON menjadi array
        if ($response && $response->histories) {
            $response->histories = json_decode($response->histories, true); // Decode JSON menjadi array
        }
    
        return view('staff.response', compact('report', 'response')); // Mengirimkan data ke view
    }
    




    public function createResponse(Request $request, $id)
    {
        // Cari laporan berdasarkan ID
        $report = Report::findOrFail($id);

        // Pastikan ada response terkait
        $response = $report->response()->first(); // Ambil tanggapan pertama (instance tunggal)

        // Jika tidak ada tanggapan, buat tanggapan baru
        if (!$response) {
            if ($request->input('response_status') === 'REJECT') {
                $response = Response::create([
                    'report_id' => $report->id, // Pastikan ada kolom report_id di tabel responses
                    'response_status' => 'REJECT', // Status default
                    'staff_id' => auth()->id(),
                ]);
                return redirect()->back()->with('response', $response, 'success', 'pengajuan ditolak');
            } else {
                $response = Response::create([
                    'report_id' => $report->id, // Pastikan ada kolom report_id di tabel responses
                    'response_status' => 'ON_PROCESS', // Status default
                    'staff_id' => auth()->id(),
                ]);
            }
        } else {
            // Jika sudah ada tanggapan, perbarui statusnya
            $response->response_status = 'ON_PROCESS';
            $response->save(); // Panggil save() pada instance tunggal
        }

        // Redirect ke halaman response_progress
        return redirect()->route('show', ['id' => $report->id])
            ->with('success', 'Laporan Sedang Diproses.');
    }

    public function storeProgress(Request $request, $reportId)
{
    $request->validate([
        'content' => 'required|string', // Validasi untuk input progres
    ]);

    $response = Response::findOrFail($reportId); // Pastikan Anda menggunakan ID yang benar

    // Ambil data historis sebelumnya, jika ada
    $histories = $response->histories ? json_decode($response->histories, true) : [];

    // Tambahkan progres baru
    $histories[] = [
        'content' => $request->content,
        'created_at' => now(),
    ];

    // Simpan kembali ke kolom JSON
    $response->histories = json_encode($histories);
    $response->save();

    return redirect()->back()->with('success', 'Progres berhasil ditambahkan.');
}


    // public function reject($id)
    // {
    //     // Cari laporan berdasarkan ID
    //     $report = Report::findOrFail($id);

    //     // Periksa apakah laporan sudah memiliki respons
    //     if ($report->response) {
    //         // Update status jika respons sudah ada
    //         $report->response->update([
    //             'response_status' => 'REJECT',
    //         ]);
    //     } else {
    //         // Buat respons baru jika belum ada
    //         $report->response()->create([
    //             'response_status' => 'REJECT',
    //             'staff_id' => auth()->id() ?? 1, // Menggunakan ID staff yang sedang login
    //         ]);
    //     }

    //     // Redirect kembali ke halaman laporan dengan pesan sukses
    //     return redirect()->route('dashboard.staff')->with('success', 'Laporan telah ditolak.');
    // }

    public function completeResponse($id)
    {
        $response = Response::findOrFail($id);

        if ($response->response_status !== 'ON_PROCESS') {
            return redirect()->back()->with('error', 'Hanya tanggapan dengan status ON_PROCESS yang dapat diselesaikan!');
        }

        $response->update(['response_status' => 'DONE']);

        return redirect()->back()->with('success', 'Laporan Telah Terselesaikan!');
    }


    public function destroy($progressId)
    {
        $progress = ResponseProgress::findOrFail($progressId);

        if ($progress->response->response_status !== 'ON_PROCESS') {
            return redirect()->back()->with('error', 'Progress tidak dapat dihapus karena status bukan ON_PROCESS!');
        }

        $progress->delete();

        return redirect()->back()->with('success', 'Progress berhasil dihapus!');
    }
}
