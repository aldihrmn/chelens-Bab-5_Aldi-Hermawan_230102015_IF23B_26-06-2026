<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Role
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto">

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.roles.update',$role) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Role Name</label>

                        <input type="text"
                               name="name"
                               value="{{ $role->name }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    @foreach($permissions as $permission)

                    <div class="mb-2">
                        <input type="checkbox"
                               name="permissions[]"
                               value="{{ $permission->name }}"
                               {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>

                        {{ $permission->name }}
                    </div>

                    @endforeach

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Role
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
