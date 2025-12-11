@extends('template.app')

@section('content')
<div class="p-6 bg-gray-100 mt-20">

    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    {{-- TOMBOL USER TERHAPUS --}}
    <a href="{{ route('admin.user.deleted') }}"
       class="bg-red-600 text-white px-4 py-2 rounded mb-4 inline-block">
        Lihat Pengguna Terhapus
    </a>

    {{-- LIST USER --}}
    <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-bold mb-4">Daftar Pengguna</h2>

        <table class="w-full">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="p-2">Nama</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>
                    <td class="p-2">
                        @if ($user->is_blocked)
                            <span class="text-red-500 font-semibold">Diblokir</span>
                        @else
                            <span class="text-green-600 font-semibold">Aktif</span>
                        @endif
                    </td>

                    <td class="p-2 space-x-2">

                        {{-- DETAIL TABUNGAN --}}
                        <a href="{{ route('admin.user.saving', $user->id) }}"
                           class="px-3 py-1 bg-blue-600 text-white rounded">
                            Tabungan
                        </a>

                        {{-- BLOKIR / UNBLOCK --}}
                        @if ($user->is_blocked)
                            <form action="{{ route('admin.user.unblock', $user->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button class="px-3 py-1 bg-green-600 text-white rounded">
                                    Unblock
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.user.block', $user->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button class="px-3 py-1 bg-yellow-600 text-white rounded">
                                    Block
                                </button>
                            </form>
                        @endif

                        {{-- DELETE (SOFT DELETE) --}}
                        <form action="{{ route('admin.user.delete', $user->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded"
                                    onclick="return confirm('Hapus pengguna ini?')">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>
@endsection
