<?php

namespace App\Services;

use App\Models\DataPemda;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class HapusPengajuanAdmin
{
    public function hapus(User $user, int $idPemda, int $idRute): string
    {
        abort_unless($user->isSuperAdmin(), 403);
        abort_unless($idRute > 0, 404);
        $db = DB::connection();
        if ($db->getDriverName() !== 'mysql') {
            throw new \RuntimeException('Hard delete administratif memerlukan MySQL/MariaDB.');
        }

        $hasil = $db->transaction(function () use ($db, $idPemda, $idRute) {
            $pemda = DataPemda::query()->whereKey($idPemda)->lockForUpdate()->firstOrFail();
            $rute = $pemda->ruteSubsidi()->whereKey($idRute)->lockForUpdate()->firstOrFail();
            $moda = $db->table('rute_subsidi_moda')->where('id_rute_subsidi', $idRute)
                ->orderBy('id_rute_subsidi_moda')->lockForUpdate()->get()->pluck('id_rute_subsidi_moda');
            $tujuan = $db->table('rute_subsidi_tujuan')->where('id_rute_subsidi', $idRute)
                ->orderBy('id_rute_subsidi_tujuan')->lockForUpdate()->get()->pluck('id_rute_subsidi_tujuan');

            $chr = $db->table('pengajuan_surat')->where(function ($q) use ($idRute, $moda) {
                $q->where('id_rute_subsidi', $idRute)->orWhereIn('id_rute_subsidi_moda', $moda);
            })->orderBy('id_pengajuan_surat')->lockForUpdate()->get();
            foreach ($chr as $c) {
                if (($c->id_rute_subsidi !== null && (int) $c->id_rute_subsidi !== $idRute)
                    || ($c->id_rute_subsidi_moda !== null && !$moda->contains($c->id_rute_subsidi_moda))) {
                    throw new \RuntimeException('Relasi CHR lintas laporan tidak konsisten.');
                }
            }
            $idChr = $chr->pluck('id_pengajuan_surat');
            $srt = $db->table('rekomendasi_teknis')->where(function ($q) use ($idRute, $idChr) {
                $q->where('id_rute_subsidi', $idRute)->orWhereIn('id_pengajuan_surat', $idChr);
            })->orderBy('id_rekomendasi_teknis')->lockForUpdate()->get();
            foreach ($srt as $s) {
                if (($s->id_rute_subsidi !== null && (int) $s->id_rute_subsidi !== $idRute)
                    || !$idChr->contains($s->id_pengajuan_surat)) {
                    throw new \RuntimeException('Relasi SRT lintas laporan tidak konsisten.');
                }
            }

            $files = $db->table('dokumen_pengajuan')->where('id_rute_subsidi', $idRute)
                ->lockForUpdate()->get()->pluck('path_file')
                ->merge($db->table('dokumen_surat')->whereIn('id_pengajuan_surat', $idChr)
                    ->lockForUpdate()->get()->pluck('path_file'))
                ->merge($srt->pluck('path_file'))->filter()->unique()->values()->all();

            // Revisi yang menunjuk LP ini dibuang, bukan laporan lain yang pernah terkait.
            $db->table('permintaan_revisi')->where(function ($q) use ($idRute, $idChr, $moda, $tujuan) {
                $q->where('id_rute_asal', $idRute)->orWhere('id_rute_baru', $idRute)
                    ->orWhereIn('id_pengajuan_surat', $idChr)
                    ->orWhereIn('id_rute_subsidi_moda', $moda)
                    ->orWhereIn('id_rute_subsidi_tujuan', $tujuan);
            })->delete();

            // Snapshot tetap RESTRICT; trigger hanya mengizinkan ID CHR yang sedang diproses.
            try {
                foreach ($idChr as $id) {
                    $db->statement('SET @ias_admin_delete_chr_id = ?', [(int) $id]);
                    $db->table('pengajuan_surat_snapshot')->where('id_pengajuan_surat', $id)->delete();
                }
            } finally {
                $db->statement('SET @ias_admin_delete_chr_id = NULL');
            }

            $db->table('rekomendasi_teknis')->whereIn('id_rekomendasi_teknis', $srt->pluck('id_rekomendasi_teknis'))->delete();
            $db->table('pengajuan_surat')->whereIn('id_pengajuan_surat', $idChr)->delete();
            // FK potensi komoditas asal adalah RESTRICT, bukan CASCADE.
            $db->table('rute_subsidi_potensi_komoditas')->where('id_rute_subsidi', $idRute)->delete();
            $nomor = $rute->nomor_laporan;
            if (!$rute->delete()) {
                throw new \RuntimeException('Gagal menghapus laporan.');
            }
            // Master wilayah dan kepemilikan Pemda tidak berubah.
            return ['nomor' => $nomor, 'files' => $files];
        });

        $cleanup = static function () use ($db, $hasil, $user) {
            Log::info('Hard delete pengajuan oleh Super Admin', [
                'id_user' => $user->id_user, 'nomor_laporan' => $hasil['nomor'],
            ]);
            foreach ($hasil['files'] as $path) {
                try {
                    // Hanya path unggahan lokal yang sah, dan tidak dipakai laporan lain.
                    if (!is_string($path) || !preg_match('~^(dokumen_pengajuan|surat_chr|rekomendasi_teknis)/[0-9]+/[^/\\\\]+$~D', $path)
                        || in_array(basename($path), ['.', '..'], true)) {
                        continue;
                    }
                    foreach (['dokumen_pengajuan', 'dokumen_surat', 'rekomendasi_teknis'] as $table) {
                        if ($db->table($table)->where('path_file', $path)->exists()) {
                            continue 2;
                        }
                    }
                    $disk = Storage::disk('local');
                    if ($disk->exists($path) && !$disk->delete($path)) {
                        throw new \RuntimeException('Gagal membersihkan berkas: ' . $path);
                    }
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        };
        if ($db->transactionLevel() > 0) {
            $db->afterCommit($cleanup);
        } else {
            $cleanup();
        }
        return $hasil['nomor'];
    }
}
