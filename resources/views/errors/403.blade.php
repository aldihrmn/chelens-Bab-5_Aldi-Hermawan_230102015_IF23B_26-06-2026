<x-app-layout>

    <div class="flex items-center justify-center py-20">

        <div class="text-center">

            <h1 class="text-6xl font-bold text-red-500">
                403
            </h1>

            <h2 class="text-xl mt-4">
                Akses Ditolak
            </h2>

            <p class="text-gray-500 mt-2">
                Anda tidak memiliki izin untuk mengakses halaman ini.
            </p>

            <a href="{{ route('dashboard') }}"
               class="mt-6 inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Kembali ke Dashboard
            </a>

        </div>

    </div>

</x-app-layout>
