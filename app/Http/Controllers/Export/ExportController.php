<?php

namespace App\Http\Controllers\Export;

use App\Http\Controllers\Controller;
use App\Models\{Kelas, Nilai, NilaiAkhir, Kehadiran, TahunAjaran, GuruMapelKelas, ProfilSiswa};
use Illuminate\Http\Request;

class ExportController extends Controller
{
    // ── Export Nilai Kelas ke Excel (CSV) ──────────────────────
    public function nilaiExcel(Request $request)
    {
        $ta      = TahunAjaran::aktif();
        $kelasId = $request->kelas_id;
        $mapelId = $request->mapel_id;

        $kelas = Kelas::findOrFail($kelasId);
        $mapel = \App\Models\MataPelajaran::findOrFail($mapelId);

        $siswaList = ProfilSiswa::where('kelas_id', $kelasId)
            ->with('user')
            ->get();

        $rows[] = ['NIS', 'Nama Siswa', 'Nilai Harian', 'UTS', 'UAS', 'Rata-rata', 'Predikat', 'Status'];

        foreach ($siswaList as $profil) {
            $nilaiSiswa = Nilai::where('siswa_id', $profil->user_id)
                ->where('mapel_id', $mapelId)
                ->where('tahun_ajaran_id', $ta->id)
                ->get();

            $harian  = $nilaiSiswa->where('komponen','harian')->avg('nilai');
            $uts     = $nilaiSiswa->where('komponen','uts')->first()?->nilai;
            $uas     = $nilaiSiswa->where('komponen','uas')->first()?->nilai;
            $rata    = $nilaiSiswa->count() ? round($nilaiSiswa->avg('nilai'), 1) : null;
            $predikat= $rata ? NilaiAkhir::hitungPredikat($rata) : '—';
            $status  = $rata ? ($rata >= $mapel->kkm ? 'Tuntas' : 'Remedial') : 'Belum Ada Data';

            $rows[] = [
                $profil->nis ?? '—',
                $profil->user->name,
                $harian ? round($harian, 1) : '—',
                $uts ?? '—',
                $uas ?? '—',
                $rata ?? '—',
                $predikat,
                $status,
            ];
        }

        $filename = "nilai_{$kelas->nama}_{$mapel->kode}_{$ta->nama}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel bisa baca UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ── Export Kehadiran Kelas ke Excel (CSV) ─────────────────
    public function kehadiranExcel(Request $request, Kelas $kelas)
    {
        $tanggal  = $request->tanggal ?? today()->toDateString();
        $bulan    = $request->bulan; // format: YYYY-MM

        $query = Kehadiran::where('kelas_id', $kelas->id)
            ->with(['siswa.profilSiswa', 'mapel']);

        if ($bulan) {
            [$y, $m] = explode('-', $bulan);
            $query->whereYear('tanggal', $y)->whereMonth('tanggal', $m);
            $filename = "kehadiran_{$kelas->nama}_{$bulan}.csv";
        } else {
            $query->where('tanggal', $tanggal);
            $filename = "kehadiran_{$kelas->nama}_{$tanggal}.csv";
        }

        $data = $query->orderBy('tanggal')->orderBy('siswa_id')->get();

        $rows[] = ['NIS', 'Nama Siswa', 'Tanggal', 'Mata Pelajaran', 'Status', 'Keterangan'];
        foreach ($data as $k) {
            $rows[] = [
                $k->siswa->profilSiswa?->nis ?? '—',
                $k->siswa->name,
                $k->tanggal->format('d/m/Y'),
                $k->mapel?->nama ?? 'Umum',
                ucfirst($k->status),
                $k->keterangan ?? '',
            ];
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ── Export Rekap Kehadiran Siswa Per Bulan ─────────────────
    public function kehadiranRekapBulanan(Request $request, Kelas $kelas)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');
        [$y, $m] = explode('-', $bulan);

        $siswaList = ProfilSiswa::where('kelas_id', $kelas->id)
            ->with('user')
            ->get();

        $rows[] = ['No', 'NIS', 'Nama Siswa', 'Hadir', 'Sakit', 'Izin', 'Alpha', 'Total', '% Hadir'];

        foreach ($siswaList as $i => $profil) {
            $rek = Kehadiran::where('siswa_id', $profil->user_id)
                ->where('kelas_id', $kelas->id)
                ->whereYear('tanggal', $y)
                ->whereMonth('tanggal', $m)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total','status');

            $hadir = $rek['hadir'] ?? 0;
            $total = $rek->sum();
            $pct   = $total > 0 ? round(($hadir / $total) * 100) : 0;

            $rows[] = [
                $i + 1,
                $profil->nis ?? '—',
                $profil->user->name,
                $hadir,
                $rek['sakit'] ?? 0,
                $rek['izin'] ?? 0,
                $rek['alpha'] ?? 0,
                $total,
                $pct . '%',
            ];
        }

        $namaBulan = \Carbon\Carbon::createFromDate($y, $m, 1)->locale('id')->isoFormat('MMMM YYYY');
        $filename  = "rekap_kehadiran_{$kelas->nama}_{$bulan}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ── Export Nilai Semua Mapel (Rapor Sementara) ─────────────
    public function raporSementara(Kelas $kelas)
    {
        $ta        = TahunAjaran::aktif();
        $siswaList = ProfilSiswa::where('kelas_id', $kelas->id)->with('user')->get();
        $mapelList = GuruMapelKelas::where('kelas_id', $kelas->id)
            ->where('tahun_ajaran_id', $ta->id)
            ->with('mapel')
            ->get()
            ->unique('mapel_id');

        // Header
        $header = ['NIS', 'Nama Siswa'];
        foreach ($mapelList as $gmk) {
            $header[] = $gmk->mapel->kode . ' (Rata)';
        }
        $header[] = 'Rata-rata Umum';
        $rows[]   = $header;

        foreach ($siswaList as $profil) {
            $row    = [$profil->nis ?? '—', $profil->user->name];
            $ratas  = [];

            foreach ($mapelList as $gmk) {
                $avg = Nilai::where('siswa_id', $profil->user_id)
                    ->where('mapel_id', $gmk->mapel_id)
                    ->where('tahun_ajaran_id', $ta->id)
                    ->avg('nilai');
                $rounded  = $avg ? round($avg, 1) : null;
                $row[]    = $rounded ?? '—';
                if ($rounded) $ratas[] = $rounded;
            }

            $row[]  = count($ratas) ? round(array_sum($ratas) / count($ratas), 1) : '—';
            $rows[] = $row;
        }

        $filename = "rapor_sementara_{$kelas->nama}_{$ta->nama}.csv";
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
