<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller {
    public function cekKoin($name) {
        $user = DB::table('users')->where('name', $name)->first();
        if ($user) {
            return response()->json(['koin' => $user->koin]);
        }
        return response()->json(['koin' => 0], 404);
    }

    public function logPinjam(Request $request) {
        $user = DB::table('users')->where('name', $request->nama_user)->first();
        $alat = DB::table('alat')->where('kode_alat', $request->nama_alat)->first();

        if (!$user || !$alat) return response()->json(['error' => 'Data tidak valid'], 400);

        if ($request->status == 'PINJAM') {
            // Potong Koin
            DB::table('users')->where('id', $user->id)->decrement('koin', 1);
            // Catat History
            DB::table('peminjaman')->insert([
                'kode_peminjaman' => 'PJM-' . date('Ymd-His') . '-' . rand(10,99),
                'user_id' => $user->id,
                'alat_id' => $alat->id,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => date('Y-m-d'),
                'tanggal_kembali_rencana' => date('Y-m-d'), // Default hari ini
                'keperluan' => 'Pinjam via Smart Drawer',
                'status' => 'dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } elseif ($request->status == 'KEMBALI') {
            // Menambahkan koin jika ada pengembalian 
            DB::table('users')->where('id', $user->id)->increment('koin', 1);
            // Update Status History
            DB::table('peminjaman')->where('user_id', $user->id)->where('alat_id', $alat->id)
                ->where('status', 'dipinjam')->update([
                    'status' => 'dikembalikan',
                    'tanggal_kembali_aktual' => date('Y-m-d'),
                    'updated_at' => now()
                ]);
        } 
        return response()->json(['success' => true]);
    }
}