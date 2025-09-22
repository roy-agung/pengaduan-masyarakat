<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Report;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function register()
    {
        return view('auth.register');
    }

    /**
     * Handle the registration request.
     */
    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|string|confirmed',
        ]);

        // Create new user with role as guest
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guest',
        ]);

        // Automatically log in the user after registration
        Auth::attempt($request->only('email', 'password'));

        return redirect()->route('landing-page')->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    public function login(){
        return view('auth.login');
    }

    public function loginAuth(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required'
        ]);
    
        // Ambil input email dan password
        $credentials = $request->only(['email', 'password']);
    
        // Coba autentikasi menggunakan Auth::attempt
        if (Auth::attempt($credentials)) {
            // Autentikasi berhasil, cek role pengguna
            $user = auth()->user(); // Ambil data pengguna yang sedang login
    
            if ($user->role == 'head-staff') {
                return redirect()->route('grafik'); // Redirect ke halaman user
            } elseif ($user->role == 'staff') {
                return redirect()->route('dashboard.staff'); // Redirect ke halaman dashboard staff
            } else {
                return redirect()->route('landing-page'); // Redirect ke halaman landing-page
            }
        } else {
            // Autentikasi gagal
            return redirect()->back()->with('failed', 'Silahkan Login dengan akun yang sudah terdaftar');
        }
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $user = User::where('role', 'staff'); // Hanya ambil akun dengan role staff
        // $user = User::where('name', 'LIKE', '%'.$request->search.'%')->orderBy('name','ASC')->simplePaginate(5);
        // return view('head-staff.create', compact('user'));
        $user = User::where('role', 'staff') // Hanya ambil akun dengan role staff
                ->where('name', 'LIKE', '%' . $request->search . '%')
                ->orderBy('name', 'ASC')
                ->simplePaginate(5);

    return view('head-staff.create', compact('user'));
    }

    public function dashboardStaff(Request $request) {
        $sort = $request->get('sort', 'asc'); // default: asc

        $reports = Report::select('*') // Mengambil semua kolom
            ->orderByRaw('JSON_LENGTH(voting) ' . $sort) // Urutkan berdasarkan jumlah vote
            ->paginate(10);
        return view('staff.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('head-staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email:dns',
            'password' => 'required',
            'role' => 'required',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('user')->with('success', 'Berhasil Menambahkan akun!');
    }

    public function logout(Request $request){
        Auth::logout();
        return redirect()->route('login')->with('success', 'Anda berhasil logout dari akun ini');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

        // Reset user password
        public function resetPassword($id)
        {
            try {
                // Find the user by ID
                $user = User::findOrFail($id);
                
                // Generate a new random password
                $newPassword = 'password123'; // You can change this to a better approach
                
                // Reset the user's password
                $user->password = Hash::make($newPassword);
                $user->save();
                
                // Set success message
                Session::flash('success', 'Password akun berhasil direset.');
            } catch (\Exception $e) {
                // Handle the error
                Session::flash('failed', 'Terjadi kesalahan saat mereset password.'.  $e->getMessage());
            }
    
            return redirect()->back()->with('success', 'Berhasil reset password akun!');
        }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('failed', 'User tidak ditemukan.');
        }
    
        $user->delete();
    
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
    // {
    //     $proses = User::where('id', $id)->delete();
    //     if($proses) {
    //         return redirect()->back()->with('success', 'Anda berhasil menghapus akun ini');
    //     } else {
    //         return redirect()->back()->with('failed', 'Mohon maaf anda gagal menghapus akun ini ');
    //     }
    // }

    
}
