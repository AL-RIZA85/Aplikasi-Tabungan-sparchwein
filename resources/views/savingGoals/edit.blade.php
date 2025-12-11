<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Edit Tabungan</title>
</head>
<body>

<form action="{{ route('savingGoals.update', $savingGoal->id) }}" method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-lg shadow-lg mt-6">
    @csrf
    @method('PUT')

    <h2 class="text-2xl font-bold mb-4">Edit Tabungan Anda</h2>

    <div class="grid gap-4 grid-cols-2">

        {{-- TITLE --}}
        <div class="col-span-2">
            <label class="block mb-2 text-sm font-medium">Nama Tabungan</label>
            <input type="text" name="title" value="{{ old('title', $savingGoal->title) }}"
                   class="bg-gray-100 border text-sm rounded w-full px-3 py-2">
        </div>




        {{-- POSTER --}}
        <div class="col-span-2">
            <label class="block mb-2 text-sm font-medium">Gambar (Poster)</label>
            <input type="file" name="poster" class="bg-gray-100 border w-full p-2 rounded">
            <p class="text-xs text-gray-500 mt-1">
                Poster saat ini: <strong>{{ $savingGoal->poster ? 'Ada' : 'Tidak Ada' }}</strong>
            </p>
        </div>

        {{-- PLAN AMOUNT --}}
        <div>
            <label class="block mb-2 text-sm font-medium">Setoran Uang</label>
            <input type="text" id="edit_plan_amount_display"
                   value="{{ number_format($savingGoal->plan_amount,0,',','.') }}"
                   class="bg-gray-100 border text-sm rounded w-full px-3 py-2"
                   oninput="syncRupiah('edit_plan_amount_display','edit_plan_amount_real')">
            <input type="hidden" name="plan_amount" id="edit_plan_amount_real"
                   value="{{ $savingGoal->plan_amount }}">
        </div>

        {{-- TARGET AMOUNT --}}
        <div>
            <label class="block mb-2 text-sm font-medium">Target Tabungan</label>
            <input type="text" id="edit_target_amount_display"
                   value="{{ number_format($savingGoal->target_amount,0,',','.') }}"
                   class="bg-gray-100 border text-sm rounded w-full px-3 py-2"
                   oninput="syncRupiah('edit_target_amount_display','edit_target_amount_real')">
            <input type="hidden" name="target_amount" id="edit_target_amount_real"
                   value="{{ $savingGoal->target_amount }}">
        </div>

        {{-- TARGET PLAN --}}
        <div>
            <label class="block mb-2 text-sm font-medium">Rencana Pengisian</label>
            <select name="target_plan"
                    class="bg-gray-100 border text-sm rounded w-full px-3 py-2">
                <option value="">-- Pilih Rencana --</option>
                <option value="harian" {{ $savingGoal->target_plan == 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="mingguan" {{ $savingGoal->target_plan == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                <option value="bulanan" {{ $savingGoal->target_plan == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </div>

        {{-- DESCRIPTION --}}
        <div class="col-span-2">
            <label class="block mb-2 text-sm font-medium">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="bg-gray-100 border text-sm rounded w-full p-3">{{ old('description', $savingGoal->description) }}</textarea>
        </div>

    </div>

    <button type="submit"
            class="mt-6 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
        Simpan Perubahan
    </button>
    <a href="{{ route('savingGoals.index') }}">
        kembali
    </a>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

<script>
function syncRupiah(displayId, hiddenId) {
    let display = document.getElementById(displayId);
    let hidden = document.getElementById(hiddenId);

    // Hapus semua karakter selain angka
    let numericValue = display.value.replace(/[^0-9]/g, '');
    hidden.value = numericValue;

    // Format tampilan sebagai Rupiah
    display.value = new Intl.NumberFormat('id-ID').format(numericValue);
}
</script>

</body>
</html>
