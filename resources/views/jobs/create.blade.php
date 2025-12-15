<x-app-layout>
    <div class="max-w-xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Tambah Lowongan Baru</h1>

        <form action="{{ route('jobs.store') }}" method="POST">
            @csrf

            <label class="block mb-2">Judul</label>
            <input type="text" name="judul" class="w-full border p-2 mb-4">

            <label class="block mb-2">Perusahaan</label>
            <input type="text" name="perusahaan" class="w-full border p-2 mb-4">

            <label class="block mb-2">Lokasi</label>
            <input type="text" name="lokasi" class="w-full border p-2 mb-4">

            <label class="block mb-2">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border p-2 mb-4"></textarea>

            <label class="block mb-2">Tipe Pekerjaan</label>
            <input type="text" name="tipe_pekerjaan" class="w-full border p-2 mb-4">

            <label class="block mb-2">Gaji</label>
            <input type="number" name="gaji" class="w-full border p-2 mb-4">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>
