<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">

        <h1 class="text-2xl font-bold mb-6 text-center">
            Daftar Lowongan Kerja
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($jobs as $job)
                <div class="p-5 bg-white rounded-lg shadow hover:shadow-lg transition">

                    <h2 class="font-bold text-xl mb-1">
                        {{ $job->judul }}
                    </h2>

                    <p class="text-gray-600">
                        {{ $job->perusahaan }}
                    </p>

                    <p class="text-gray-500 text-sm mb-3">
                        📍 {{ $job->lokasi }}
                    </p>

                    <p class="text-gray-700 text-sm">
                        {{ \Illuminate\Support\Str::limit($job->deskripsi, 100) }}
                    </p>

                    <a href="{{ route('jobs.show', $job->id) }}"
                       class="block mt-4 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded">
                        Lihat Detail
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
