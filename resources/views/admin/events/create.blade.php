@extends('template.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">
    <h1 class="text-3xl font-bold mb-6">Tambah Event</h1>

    <a href="{{ route('admin.event.index') }}"
       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded mb-4 inline-block">
        Kembali
    </a>

    <form action="{{ route('admin.event.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Deskripsi</label>
            <textarea name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ old('start_date') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Tanggal Selesai</label>
            <input type="date" name="end_date" value="{{ old('end_date') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
