@extends('template.app')

@section('content')

<div class="p-6 bg-gray-100 mt-30">

    <h1 class="text-3xl font-bold mb-6">User Terhapus (Soft Delete)</h1>

    <a href="{{ route('admin.dashboard') }}"
       class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block">Kembali</a>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Dihapus Pada</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($users as $index => $user)
                <tr>
                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                    <td class="px-6 py-4">{{ $user->email }}</td>
                    <td class="px-6 py-4">{{ $user->deleted_at }}</td>

                    <td class="px-6 py-4 space-x-2">

                        {{-- Restore --}}
                        <form action="{{ route('admin.user.restore', $user->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                Restore
                            </button>
                        </form>

                        {{-- Force Delete --}}
                        <form action="{{ route('admin.user.force_delete', $user->id) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Hapus permanen user ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                Hapus Permanen
                            </button>
                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-600">
                        Tidak ada user yang terhapus.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
