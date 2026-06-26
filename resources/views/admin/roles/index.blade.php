<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Role
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto">

            <div class="mb-4">
                <a href="{{ route('admin.roles.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah Role
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded p-6">

                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Role</th>
                            <th class="p-3">Permission</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($roles as $role)
                        <tr class="border-b">
                            <td class="p-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-3">
                                {{ $role->name }}
                            </td>

                            <td class="p-3">
                                {{ $role->permissions->count() }}
                            </td>

                            <td class="p-3">

                                <a href="{{ route('admin.roles.edit',$role) }}"
                                   class="text-blue-600">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.roles.destroy',$role) }}"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="text-red-600 ml-2"
                                            onclick="return confirm('Hapus role?')">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>
    </div>
</x-app-layout>
