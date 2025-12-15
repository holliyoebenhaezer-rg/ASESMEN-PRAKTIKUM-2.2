<x-app-layout>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4">

        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-8">

            {{-- HEADER --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Form Lamaran Pekerjaan
                </h1>
                <p class="text-gray-500 mt-2">
                    {{ $job->judul }}
                </p>
            </div>

            {{-- FORM --}}
            <form method="POST"
                  action="{{ route('lamaran.store', $job->id) }}"
                  enctype="multipart/form-data"
                  class="space-y-6">

                @csrf

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text"
                           name="nama_pelamar"
                           required
                           placeholder="Masukkan nama lengkap"
                           class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-gray-800">
                </div>

                {{-- GRID USIA & PENDIDIKAN --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- USIA --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Usia
                        </label>
                        <input type="number"
                               name="usia"
                               required
                               placeholder="Contoh: 22"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-gray-800">
                    </div>

                    {{-- PENDIDIKAN --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Pendidikan Terakhir
                        </label>
                        <select name="pendidikan"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-gray-800">
                            <option value="">-- Pilih Pendidikan --</option>
                            <option>SMA / SMK</option>
                            <option>D3</option>
                            <option>S1</option>
                            <option>S2</option>
                        </select>
                    </div>

                </div>

                {{-- CV --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Upload CV (PDF)
                    </label>
                    <input type="file"
                           name="cv"
                           accept=".pdf"
                           required
                           class="w-full rounded-lg border-gray-300 px-4 py-3 bg-white text-gray-700">
                    <p class="text-xs text-gray-500 mt-1">
                        Format PDF, maksimal 2MB
                    </p>
                </div>

                {{-- TOMBOL --}}
                <div class="pt-6">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-lg transition duration-200">
                        🚀 Kirim Lamaran
                    </button>
                </div>

            </form>

        </div>

    </div>
</x-app-layout>
