<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchModel;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TeamVerificationController extends Controller
{
    // Menampilkan daftar semua tim yang mendaftar di dashboard admin
    public function index(Request $request)
    {
        $query = Team::with('user')->withCount('players');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_tim', 'like', "%{$search}%")
                    ->orWhere('asal_sekolah', 'like', "%{$search}%")
                    ->orWhere('nama_pelatih', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori') && array_key_exists($request->input('kategori'), Team::KATEGORI_LIST)) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('status') && in_array($request->input('status'), ['pending', 'approved', 'rejected'], true)) {
            $query->where('status_verifikasi', $request->input('status'));
        }

        $teams = $query->latest()->paginate(15)->withQueryString();

        return view('admin.teams.index', compact('teams'));
    }

    // Export data tim terverifikasi beserta daftar pemainnya ke format CSV (UTF-8 BOM)
    public function export()
    {
        $teams = Team::with(['players' => fn ($query) => $query->orderBy('nomor_punggung')])
            ->where('status_verifikasi', 'approved')
            ->orderBy('kategori')
            ->orderBy('nama_tim')
            ->get();

        $filename = 'smean-cup-2026-tim-roster-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($teams) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar rapi dibuka di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nama Tim',
                'Kategori',
                'Asal Sekolah',
                'Nama Pelatih / Official',
                'No. WhatsApp',
                'Status Verifikasi',
                'No. Punggung',
                'Nama Pemain',
                'Posisi',
                'NISN',
                'Jumlah Gol',
            ]);

            foreach ($teams as $team) {
                $kategoriLabel = Team::KATEGORI_LIST[$team->kategori ?? 'putra'] ?? ($team->kategori ?? 'putra');

                if ($team->players->isEmpty()) {
                    fputcsv($handle, [
                        $team->nama_tim,
                        $kategoriLabel,
                        $team->asal_sekolah,
                        $team->nama_pelatih,
                        $team->no_wa,
                        $team->status_verifikasi,
                        '-',
                        'Belum ada pemain terdaftar',
                        '-',
                        '-',
                        0,
                    ]);
                    continue;
                }

                foreach ($team->players as $player) {
                    fputcsv($handle, [
                        $team->nama_tim,
                        $kategoriLabel,
                        $team->asal_sekolah,
                        $team->nama_pelatih,
                        $team->no_wa,
                        $team->status_verifikasi,
                        $player->nomor_punggung,
                        $player->nama_lengkap,
                        $player->posisi,
                        $player->nisn ?: '-',
                        $player->jumlah_gol,
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Halaman cetak roster pemain per tim untuk panitia meja pertandingan
    public function printRoster(Team $team)
    {
        $team->load(['players' => fn ($query) => $query->orderBy('nomor_punggung')]);

        return view('admin.teams.print-roster', compact('team'));
    }

    // Mengubah status verifikasi tim (approved / rejected)
    public function updateStatus(Request $request, Team $team)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:pending,approved,rejected',
        ]);

        $team->update([
            'status_verifikasi' => $request->status_verifikasi,
        ]);

        return redirect()->back()->with('success', 'Status verifikasi tim berhasil diperbarui!');
    }

    // Menghapus data tim, file di storage, dan membersihkan jadwal pertandingan terkait
    public function destroy(Team $team)
    {
        DB::transaction(function () use ($team) {
            // Bersihkan jadwal pertandingan yang melibatkan tim ini (home atau away)
            MatchModel::where('team_home_id', $team->id)
                ->orWhere('team_away_id', $team->id)
                ->delete();

            // Hapus file logo tim jika ada
            if ($team->logo_tim
                && ! Team::where('logo_tim', $team->logo_tim)->whereKeyNot($team->getKey())->exists()
                && Storage::disk('public')->exists($team->logo_tim)) {
                Storage::disk('public')->delete($team->logo_tim);
            }

            // Hapus berkas syarat jika ada
            if ($team->berkas_syarat
                && ! Team::where('berkas_syarat', $team->berkas_syarat)->whereKeyNot($team->getKey())->exists()
                && Storage::disk('public')->exists($team->berkas_syarat)) {
                Storage::disk('public')->delete($team->berkas_syarat);
            }

            if ($team->bukti_pembayaran
                && ! Team::where('bukti_pembayaran', $team->bukti_pembayaran)->whereKeyNot($team->getKey())->exists()
                && Storage::disk('public')->exists($team->bukti_pembayaran)) {
                Storage::disk('public')->delete($team->bukti_pembayaran);
            }

            // Hapus record tim
            $team->delete();
        });

        return redirect()->route('admin.teams.index')->with('success', 'Data tim dan seluruh berkas terkait berhasil dihapus!');
    }
}
