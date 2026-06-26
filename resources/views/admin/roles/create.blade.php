<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Role
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto">

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.roles.store') }}"
                      method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium">
                            Role Name
                        </label>

                        <input type="text"
                               name="name"
                               class="w-full border rounded px-3 py-2 mt-2"
                               placeholder="Contoh: supervisor">
                    </div>

                    <div class="border rounded p-4 mb-4">
                        <h3 class="font-bold text-gray-500 text-sm mb-3">
                            DASHBOARD MANAGEMENT
                        </h3>

                        @foreach($permissions->where('name','view-dashboard') as $permission)
                            <div>
                                <input type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}">
                                {{ $permission->name }}
                            </div>
                        @endforeach
                    </div>

                    <div class="border rounded p-4 mb-4">
                        <h3 class="font-bold text-gray-500 text-sm mb-3">
                            USERS MANAGEMENT
                        </h3>

                        @foreach($permissions->whereIn('name',[
                            'view-users',
                            'edit-users',
                            'delete-users'
                        ]) as $permission)

                        <div>
                            <input type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->name }}">

                            {{ $permission->name }}
                        </div>

                        @endforeach
                    </div>

                    <div class="border rounded p-4 mb-4">
                        <h3 class="font-bold text-gray-500 text-sm mb-3">
                            ROLES MANAGEMENT
                        </h3>

                        @foreach($permissions->whereIn('name',[
                            'view-roles',
                            'create-roles',
                            'edit-roles',
                            'delete-roles'
                        ]) as $permission)

                        <div>
                            <input type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->name }}">

                            {{ $permission->name }}
                        </div>

                        @endforeach
                    </div>

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save Role
                    </button>

                    <a href="{{ route('admin.roles.index') }}"
                       class="bg-gray-300 px-4 py-2 rounded ml-2">
                        Cancel
                    </a>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
