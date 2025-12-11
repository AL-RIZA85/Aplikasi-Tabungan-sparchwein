@extends('template.app')

@section('content')
    <div class="p-6 bg-gray-100 mt-20">
        <h1 class="text-3xl font-bold mb-6">Goal Tabungan: {{ $user->email }}</h1>

        <a href="{{ route('admin.dashboard') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded inline-block mb-4">
            Kembali ke Dashboard
        </a>

        <div class="bg-white shadow rounded-lg p-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Judul Goal</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Target</th>
                        <th class="px-6 py-3">Tenggat</th>
                        <th class="px-6 py-3">Total Ditabung</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($savingGoals as $index => $goal)
                        <tr>
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">{{ $goal->title }}</td>
                            <td class="px-6 py-4 capitalize">{{ $goal->category }}</td>
                            <td class="px-6 py-4">
                                Rp {{ number_format($goal->target_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $goal->target_date ? date('d M Y', strtotime($goal->target_date)) : '-' }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-green-600">
                                Rp {{ number_format($goal->transactions->sum('amount'), 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route('admin.goal.transactions', $goal->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                    Lihat Transaksi
                                </a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                Belum ada tujuan tabungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
