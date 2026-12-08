<?php

namespace App\Support;

use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\User;
use App\Models\Visit;
use App\Notifications\KlinikNotification;
use Illuminate\Support\Facades\Notification;

/**
 * Pusat pengiriman notifikasi. Gagal kirim tidak boleh menggagalkan proses utama
 * (mis. tabel notifications belum dimigrasi), jadi semua dibungkus rescue().
 */
class Notifier
{
    /** Admin: ada akun baru mendaftar. */
    public static function akunBaru(User $user): void
    {
        self::kirim(User::role('admin')->get(), 'user-plus', 'blue', 'Akun baru terdaftar',
            "{$user->name} ({$user->email}) baru saja mendaftar sebagai pasien.",
            route('users.index', [], false));
    }

    /** Dokter: pasien mendaftar ke dokternya. Pasien: dikabari bila admin yang mendaftarkan. */
    public static function kunjunganBaru(Visit $v, User $oleh): void
    {
        $v->loadMissing(['patient', 'doctor']);
        $url = route('visits.show', $v, false);

        self::kirim([$v->doctor->user], 'clipboard-list', 'teal', 'Pasien baru menunggu',
            "{$v->patient->nama} mendaftar untuk ".self::tgl($v).", antrian no. {$v->no_antrian}.", $url, $oleh);

        self::kirim([$v->patient->user], 'calendar-check', 'teal', 'Kunjungan Anda terdaftar',
            "Antrian no. {$v->no_antrian} dengan {$v->doctor->nama} pada ".self::tgl($v).'.', $url, $oleh);
    }

    /** Pasien: kunjungan diterima / mulai diperiksa. Dokter: dikabari bila admin yang meneruskan. */
    public static function kunjunganDiterima(Visit $v, User $oleh): void
    {
        $v->loadMissing(['patient', 'doctor']);
        $url = route('visits.show', $v, false);

        self::kirim([$v->patient->user], 'stethoscope', 'green', 'Dokter siap memeriksa Anda',
            "{$v->doctor->nama} menerima kunjungan Anda (antrian no. {$v->no_antrian}, ".self::tgl($v).').', $url, $oleh);

        self::kirim([$v->doctor->user], 'user-check', 'blue', 'Pasien siap diperiksa',
            "{$v->patient->nama} (antrian no. {$v->no_antrian}) diteruskan kepada Anda.", $url, $oleh);
    }

    /** Dokter dan pasien: kunjungan dibatalkan (yang membatalkan tidak dikabari). */
    public static function kunjunganBatal(Visit $v, User $oleh): void
    {
        $v->loadMissing(['patient', 'doctor']);
        $url = route('visits.show', $v, false);

        self::kirim([$v->doctor->user, $v->patient->user], 'calendar-x', 'red', 'Kunjungan dibatalkan',
            "Kunjungan {$v->patient->nama} dengan {$v->doctor->nama} (".self::tgl($v).') dibatalkan.', $url, $oleh);
    }

    /** Pasien: hasil pemeriksaan (rekam medis) sudah tersedia. */
    public static function rekamMedis(MedicalRecord $r, User $oleh): void
    {
        $r->loadMissing(['visit.patient', 'visit.doctor']);
        $v = $r->visit;

        self::kirim([$v->patient->user], 'file-text', 'green', 'Hasil pemeriksaan tersedia',
            "Rekam medis kunjungan ".self::tgl($v)." bersama {$v->doctor->nama} sudah bisa dilihat.",
            route('medical-records.show', $r, false), $oleh);
    }

    /** Admin: stok obat baru saja turun di bawah batas. */
    public static function stokMenipis(Medicine $m): void
    {
        self::kirim(User::role('admin')->get(), 'pill', 'amber', 'Stok obat menipis',
            "{$m->nama} tersisa {$m->stok} {$m->satuan}.", route('medicines.index', [], false));
    }

    private static function tgl(Visit $v): string
    {
        return $v->tanggal->copy()->locale('id')->translatedFormat('j M Y');
    }

    /** Kirim ke penerima (null / sama dengan pelaku dilewati). */
    private static function kirim(iterable $penerima, string $ikon, string $tone, string $judul, string $pesan, string $url, ?User $oleh = null): void
    {
        $tujuan = collect($penerima)->filter()->unique('id')
            ->reject(fn ($u) => $oleh && $u->id === $oleh->id)->values();

        if ($tujuan->isEmpty()) {
            return;
        }

        rescue(fn () => Notification::send($tujuan, new KlinikNotification(
            compact('ikon', 'tone', 'judul', 'pesan', 'url')
        )), null, true);
    }
}
