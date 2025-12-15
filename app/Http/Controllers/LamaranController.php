<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Lamaran;
use Illuminate\Http\Request;

class LamaranController extends Controller
{
    // Tampilkan form melamar
    public function create(Job $job)
    {
        return view('pelamar.lamaran.create', compact('job'));
    }

        // Simpan lamaran
    public function store(Request $request, $jobId)
    {
        $request->validate([
            'nama_pelamar' => 'required|string|max:255',
            'usia' => 'required|integer|min:15|max:60',
            'pendidikan' => 'required|string|max:255',
            'cv' => 'required|mimes:pdf|max:2048',
        ]);

        $path = $request->file('cv')->store('cv', 'public');

        Lamaran::create([
            'job_id' => $jobId,
            'user_id' => auth()->id(),
            'nama_pelamar' => $request->nama_pelamar,
            'usia' => $request->usia,
            'pendidikan' => $request->pendidikan,
            'cv' => $path,
        ]);

        return redirect('/dashboard')->with('success', 'Lamaran berhasil dikirim!');
    }

    public function index()
{
    $lamarans = Lamaran::with(['user', 'job'])->latest()->get();

    return view('admin.lamaran.index', compact('lamarans'));
}

public function update(Request $request, Lamaran $lamaran)
{
    $lamaran->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Status lamaran berhasil diperbarui');
}

}
