<?php

namespace App\Http\Controllers;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{   
        public function index()
    {
        $jobs = Job::latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }
    
    // FORM TAMBAH LOWONGAN
    public function create()
    {
        return view('jobs.create');
    }

    // SIMPAN LOWONGAN
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'perusahaan' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'tipe_pekerjaan' => 'required',
            'gaji' => 'nullable|numeric',
        ]);

        Job::create($request->all());

        return redirect('/')->with('success', 'Lowongan berhasil ditambahkan');
    }
}
