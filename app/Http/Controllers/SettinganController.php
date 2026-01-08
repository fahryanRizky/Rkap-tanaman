<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\MasterPeriode;
use Illuminate\Support\Facades\Auth;

class SettinganController extends Controller
{
    public function tampil(){
        $periode      = MasterPeriode::all();
        $periodeAktif = MasterPeriode::where('is_active', 1)->first();
        $user         = User::paginate(10);

        return view('setting.settingan', [
            'tampil'       => $user,
            'periode'      => $periode,
            'periodeAktif' => $periodeAktif,
        ]);
    }

    public function ubah(Request $request)
    {
        // Update Periode Aktif
        $periodeId = $request->input('periode_is_active');
        MasterPeriode::query()->update(['is_active' => 0]);
        if (!empty($periodeId)) {
            MasterPeriode::where('id', $periodeId)->update(['is_active' => 1]);
        }
        $userActive = $request->input('is_active', []);

        foreach ($userActive as $userId => $value) {
            User::where('id', $userId)->update(['is_active' => 1]);
        }

        // Kedua, setel semua pengguna yang tidak dicentang menjadi non-aktif (0)
        $allUserIds = User::pluck('id')->toArray(); // Ambil semua ID pengguna
        $checkedUserIds = array_keys($userActive); // ID pengguna yang dicentang

        $uncheckedUserIds = array_diff($allUserIds, $checkedUserIds);
        foreach ($uncheckedUserIds as $userId) {
            User::where('id', $userId)->update(['is_active' => 0]);
        }
        return redirect('settingan')->with('success', 'Data berhasil disimpan!');
    }

    public function hapus($id)
    {
        $kathap = User::findOrFail($id);
        $kathap->delete();
        session()->flash('success', 'Akun berhasil dihapus');
        return redirect('settingan');
    }

    public function git(){
        return view('/git');
    }

}
