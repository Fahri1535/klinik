<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user     = $request->user();
        // Dokter hanya melihat jadwal praktik miliknya sendiri (dokter yang terhubung ke akunnya).
        $hanyaSendiri = $user->hasRole('dokter') && ! $user->hasRole('admin');
        $hari     = $request->query('hari');
        $doctorId = $hanyaSendiri ? null : $request->query('doctor_id');
        $urutHari = "CASE hari ".collect(Schedule::HARI)->map(fn ($h, $i) => "WHEN '{$h}' THEN {$i}")->implode(' ')." ELSE 99 END";

        $doctors = Doctor::query()
            ->when($hanyaSendiri, fn ($q) => $q->where('user_id', $user->id))
            ->when($doctorId, fn ($q) => $q->whereKey($doctorId))
            ->when($hari, fn ($q) => $q->whereHas('schedules', fn ($s) => $s->where('hari', $hari)))
            ->with(['schedules' => function ($q) use ($hari, $urutHari) {
                $q->when($hari, fn ($s) => $s->where('hari', $hari))
                  ->orderByRaw($urutHari)
                  ->orderBy('jam_mulai');
            }])
            ->orderBy('nama')
            ->get();

        return view('schedules.index', [
            'doctors'      => $doctors,
            'semuaDokter'  => $hanyaSendiri ? collect() : Doctor::orderBy('nama')->get(['id', 'nama']),
            'hanyaSendiri' => $hanyaSendiri,
        ]);
    }

    public function create(Request $request)
    {
        return view('schedules.create', [
            'schedule' => new Schedule(['doctor_id' => $request->query('doctor_id'), 'kuota' => 20]),
            'doctors'  => Doctor::orderBy('nama')->get(),
        ]);
    }

    public function store(ScheduleRequest $request)
    {
        Schedule::create($request->validated());

        return redirect()->route('schedules.index')->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        return view('schedules.edit', [
            'schedule' => $schedule,
            'doctors'  => Doctor::orderBy('nama')->get(),
        ]);
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $schedule->update($request->validated());

        return redirect()->route('schedules.index')->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->visits()->exists()) {
            return redirect()->route('schedules.index')
                ->with('error', 'Jadwal tidak bisa dihapus karena sudah dipakai pada data kunjungan.');
        }

        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal praktik berhasil dihapus.');
    }
}
