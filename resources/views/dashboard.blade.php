<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">

                    <h2 class="text-3xl mb-3">
                        Selamat datang,
                        <strong>{{ Auth::user()->name }}!</strong>
                    </h2>

                    <p class="text-lg text-gray-600 mb-8">
                        Role Anda:
                        <span class="font-bold text-blue-600">
                            {{ Auth::user()->getRoleNames()->implode(', ') }}
                        </span>
                    </p>

                    @role('admin')
                    <div class="bg-blue-50 rounded-lg p-6">

                        <h3 class="text-2xl font-semibold text-blue-800 mb-6">
                            Menu Admin
                        </h3>

                        <div class="flex gap-4">

                            <a href="{{ route('admin.users.index') }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                                Kelola User
                            </a>

                            <a href="{{ route('admin.roles.index') }}"
                               class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold">
                                Kelola Role
                            </a>

                        </div>

                    </div>
                    @endrole

                    @role('manager')
                    <div class="bg-green-100 p-5 rounded-lg">

                        <h3 class="font-bold text-green-700 mb-2">
                            Informasi Manager
                        </h3>

                        <p class="text-green-700">
                            Anda login sebagai Manager dan hanya dapat mengakses dashboard.
                        </p>

                    </div>
                    @endrole

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
