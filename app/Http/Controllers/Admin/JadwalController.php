<?php namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Jadwal, Kelas, MataPelajaran, User, TahunAjaran, ActivityLog};
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $ta       = TahunAjaran::aktif();
        $kelasList = Kelas::where('tahun_ajaran_id', $ta->id)->with('waliKelas')->get();
        $selected  = request('kelas_id') ? Kelas::find(request('kelas_id')) : $kelasList->first();
        $hari      = ['senin','selasa','rabu','kamis','jumat','sabtu'];

        $jadwal = $selected ? Jadwal::where('kelas_id', $selected->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with(['mapel','guru'])
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari') : collect();

        $jamList = Jadwal::where('tahun_ajaran_id', $ta->id)
            ->select('jam_mulai','jam_selesai','jam_ke')
            ->distinct()->orderBy('jam_ke')->get();

        return view('admin.jadwal.index', compact('kelasList','selected','jadwal','hari','jamList','ta'));
    }

    public function create()
    {
        $ta        = TahunAjaran::aktif();
        $kelasList = Kelas::where('tahun_ajaran_id', $ta->id)->get();
        $mapelList = MataPelajaran::where('is_aktif',true)->get();
        $guruList  = User::where('role','guru')->where('is_active',true)->get();
        return view('admin.jadwal.create', compact('kelasList','mapelList','guruList','ta'));
    }

    public function store(Request $request)
    {
        $ta = TahunAjaran::aktif();
        $validated = $request->validate([
            'kelas_id'   => 'required|exists:kelas,id',
            'mapel_id'   => 'required|exists:mata_pelajaran,id',
            'guru_id'    => 'required|exists:users,id',
            'hari'       => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'jam_mulai'  => 'required',
            'jam_selesai'=> 'required',
            'jam_ke'     => 'required|integer|min:1',
            'ruangan'    => 'nullable|string|max:50',
        ]);

        Jadwal::create($validated + ['tahun_ajaran_id' => $ta->id]);
        ActivityLog::catat('buat_jadwal', "Jadwal baru ditambahkan");
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return back()->with('success', 'Jadwal dihapus.');
    }
}
