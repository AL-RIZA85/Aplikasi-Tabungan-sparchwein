@extends('template.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <h1 class="text-2xl font-bold mb-4">Transaksi: {{ $goal->title }}</h1>

    <a href="{{ url()->previous() }}"
       class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block">
        Kembali
    </a>

    <div class="bg-white shadow p-4 rounded">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Jumlah (Rp)</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($goal->transactions as $index => $trx)
                <tr>
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">{{ $trx->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-2">
                        Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>
@endsection

