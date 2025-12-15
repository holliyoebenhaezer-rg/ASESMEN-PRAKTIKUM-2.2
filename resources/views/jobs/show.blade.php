<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4">

        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">

            {{-- JUDUL --}}
            <h1 class="text-3xl font-bold text-gray-900 mb-3">
                {{ $job->judul }}
            </h1>

            {{-- INFO --}}
            <div class="text-gray-700 space-y-1 mb-6">
                <p><strong>Perusahaan:</strong> {{ $job->perusahaan }}</p>
                <p><strong>Lokasi:</strong> {{ $job->lokasi }}</p>

                @if(!empty($job->tipe_pekerjaan))
                    <p><strong>Tipe:</strong> {{ $job->tipe_pekerjaan }}</p>
                @endif
            </div>

            <hr class="my-6">

            {{-- DESKRIPSI --}}
            <h2 class="text-xl font-semibold text-gray-800 mb-3">
                Deskripsi Pekerjaan
            </h2>

            <p class="text-gray-800 whitespace-pre-line leading-relaxed">
                {{ $job->deskripsi }}
            </p>

            {{-- TOMBOL --}}
            <div class="mt-10">

                @guest
                    <a href="{{ route('login') }}"
                       style="
                           background-color:#2563eb;
                           color:white;
                           padding:14px 28px;
                           border-radius:10px;
                           display:inline-block;
                           font-weight:700;
                           box-shadow:0 6px 15px rgba(0,0,0,0.25);
                       ">
                        🔐 LOGIN UNTUK MELAMAR
                    </a>
                @endguest

                @auth
                    <a href="{{ route('lamaran.create', $job->id) }}"
                       style="
                           background-color:#16a34a;
                           color:white;
                           padding:16px 32px;
                           border-radius:12px;
                           display:inline-block;
                           font-weight:800;
                           font-size:18px;
                           box-shadow:0 8px 20px rgba(0,0,0,0.35);
                           border:2px solid #14532d;
                       ">
                        📄 LAMAR SEKARANG
                    </a>
                @endauth

            </div>

        </div>

    </div>
</x-app-layout>
