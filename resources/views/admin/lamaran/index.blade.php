<x-app-layout>
    <div class="py-10 px-4 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg p-6">

            {{-- HEADER --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    Daftar Lamaran Masuk
                </h1>
                <p class="text-gray-500 mt-1">
                    Kelola lamaran pekerjaan dari para pelamar
                </p>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nama Pelamar</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Usia</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Pendidikan</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Lowongan</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">CV</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse ($lamarans as $lamaran)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-4 py-3 text-gray-800 font-medium">
                                    {{ $lamaran->nama_pelamar }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $lamaran->usia }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $lamaran->pendidikan }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $lamaran->job->judul }}
                                </td>

                                {{-- CV --}}
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ asset('storage/' . $lamaran->cv) }}"
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800 font-semibold">
                                        Lihat CV
                                    </a>
                                </td>

                                {{-- STATUS --}}
                                <td class="px-4 py-3 text-center">
                                    @if ($lamaran->status === 'Menunggu')
                                        <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700">
                                            Menunggu
                                        </span>
                                    @elseif ($lamaran->status === 'Diterima')
                                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                                            Diterima
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-4 py-3 text-center">
                                    <form method="POST"
                                          action="{{ route('lamaran.update', $lamaran->id) }}"
                                          class="flex justify-center gap-2">
                                        @csrf
                                        @method('PUT')

                                        <button name="status" value="Diterima"
                                            class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded">
                                            Terima
                                        </button>

                                        <button name="status" value="Ditolak"
                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded">
                                            Tolak
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada lamaran masuk
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    </div>
</x-app-layout>
