<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Report;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;


class ReportController extends Controller
{
    // function guest
    public function index(Request $request)
    {
        // Ambil provinsi dari input
        $province = $request->input('province');

        // Filter laporan berdasarkan provinsi jika ada
        $reports = Report::when($province, function ($query, $province) {
            return $query->where('province', $province);
        })->paginate(10);

        return view('guest.landing-page', compact('reports'));
    }

    public function list_report(){
        $reports = Report::with('response')->get();
        $reports = Report::all();
        $reports = Report::paginate(10);
        return view('guest.index', compact('reports'));
    }

    // excel export
    public function data(){
        $reports = Report::with('user')->simplePaginate(5);
        return view ('staff.excel', compact('reports'));
    }

    public function exportData() {
        $file_name ='Data Laporan'.'.xlsx';

        return Excel::download(new ReportExport, $file_name);
    }
// function staff
    public function reportStaff(){
        $reports = Report::all();
        $reports = Report::paginate(10);
        return view ('staff.index', compact('reports'));
    }

    public function grafik() {

        $reports = Report::all();
        $response = Response::all();

        $reports_count = count($reports);
        $response_count = count($response);

        return view('head-staff.grafik', compact('reports_count', 'response_count'));
    }

    public function create()
    {
        return view('guest.create-report');
    }

    public function voting(Request $request, $id)
    {
        $reports = Report::findOrFail($id);
    
        // Ambil data voting dari kolom
        $voting = json_decode($reports->voting, true) ?? []; // Gunakan array kosong jika null
    
        // ID user saat ini
        $userId = auth()->id();
    
        if (in_array($userId, $voting)) {
            // Jika user sudah voting, hapus dari daftar
            $voting = array_diff($voting, [$userId]);
            $message = 'Voting dihapus!';
        } else {
            // Jika user belum voting, tambahkan ke daftar
            $voting[] = $userId;
            $message = 'Voting berhasil!';
        }
    
        // Simpan kembali ke database
        $reports->voting = json_encode($voting);
        $reports->save();
    
        return redirect()->back()->with('success', $message);
    }
    



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // In ReportController.php


        $request->validate([
            'province' => 'required|string',
            'regency' => 'required|string',
            'subdistrict' => 'required|string',
            'village' => 'required|string',
            'type' => 'required|in:kejahatan,sosial,pembangunan', // hanya menerima nilai tertentu
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required',
            'statement' => 'required',
        ]);

        // ... (rest of the code remains the same)


        // Handle upload image
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads', 'public');
        }

        // Simpan data ke database
        $proses = Report::create([
            'province' => $request->province,
            'regency' => $request->regency,
            'subdistrict' => $request->subdistrict,
            'village' => $request->village,
            'type' => $request->type,
            'image' => $imagePath,
            'description' => $request->description,
            'statement' => $request->statement,
            'user_id' => auth()->id(), // Pastikan ini mengembalikan ID pengguna yang valid
            'user_email' => auth()->user()->email, // Pastikan pengguna terautentikasi
        ]);
        if ($proses) {
            return redirect()->route('report')->with('success', 'Laporan berhasil dikirim');
        } else {
            return redirect()->route('report.add')->with('error', 'Laporan gagal dikirim');
        }
        
    }


    // Method untuk menampilkan hasil laporan

    /**
     * Display the specified resource.
     */
    public function incrementViewers($id)
{
    $report = Report::findOrFail($id);
    $report->increment('viewers');

    return response()->json(['success' => true]);
}
    public function show(Request $request, $id)
    {
        $report = Report::findOrFail($id);
    
        // Tingkatkan jumlah penonton
        $report->increment('viewers');

    return view('guest.landing-page', compact('reports'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report, $id)
    {
        // Cari report berdasarkan ID
        $report = Report::findOrFail($id);

        // Hapus file gambar dari storage jika ada
        if ($report->image) {
            Storage::delete('public/' . $report->image);
            // Hapus report
            $report->delete();

             // Redirect dengan pesan sukses
    return redirect()->route('report')->with('success', 'Report berhasil dihapus!');
        }
    }
}
