<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Mahasiswa</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="container mx-auto p-6 md:p-10">

        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Data Mahasiswa</h1>

        <a href="{{ route('mahasiswa.create') }}"
           class="inline-block bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded mb-6 transition duration-300">
           + Tambah Mahasiswa
        </a>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Jurusan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Angkatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No HP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($mahasiswas as $m)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $m->nim }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $m->nama }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $m->jurusan }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $m->angkatan }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $m->no_hp }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $m->alamat }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                            <a href="{{ route('mahasiswa.edit', $m->nim) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>

                            <form action="{{ route('mahasiswa.destroy', $m->nim) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Data mahasiswa masih kosong.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

