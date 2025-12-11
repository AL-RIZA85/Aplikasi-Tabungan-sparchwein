@extends('template.app')

@section('content')
<div class="p-6 bg-white rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4">Chart Transaksi - {{ $goal->title }}</h2>

   <a href="{{ route('savingGoals.pdf', $goal->id) }}"
   class="bg-white text-gray-800 font-semibold px-4 py-2 rounded-lg shadow inline-block hover:bg-gray-200">
   Download PDF
</a>


    <canvas id="transactionChart" class="w-full h-64"></canvas>

    <a href="{{ route('savingGoals.savingUpdate', $goal->id) }}" class="mt-4 inline-block text-blue-600 hover:underline">
        Kembali ke Tabungan
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($goal->transactions->map(function($t) {
    return \Carbon\Carbon::parse($t->transaction_date)->format('d M Y');
}));

const data = @json($goal->transactions->pluck('amount'));

const ctx = document.getElementById('transactionChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Setoran (Rp)',
            data: data,
            fill: false,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            pointRadius: 5,
            pointHoverRadius: 7,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            },
            x: {
                ticks: {
                    autoSkip: false
                }
            }
        }
    }
});
</script>
@endsection
