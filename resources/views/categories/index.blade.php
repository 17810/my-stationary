@extends('dashboard-layouts.layout')
@section('title','Daftar Kategori')
@section('content')

<div class="max-w-6xl mx-auto px-6 py-8">

    {{-- Title --}}
    <h1 class="text-2xl font-semibold text-gray-800 mb-6">
        Daftar Kategori
    </h1>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Tambah --}}
    <div class="mb-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-medium text-gray-700">
            Tambah Kategori
        </h2>

        <form action="{{ route('categories.store') }}" method="POST" class="flex flex-col gap-4 sm:flex-row">
            @csrf
            <input 
                type="text" 
                id="name" 
                name="name" 
                placeholder="Nama Kategori"
                required
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
            <button 
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700 transition"
            >
                Tambah
            </button>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">ID</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Nama Kategori</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $item)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $item->id }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $item->name }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            {{-- Update --}}
                            <form action="{{ route('categories.update', $item->id) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <input 
                                    type="text" 
                                    name="name" 
                                    value="{{ $item->name }}" 
                                    required
                                    class="w-40 rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:border-yellow-500 focus:outline-none focus:ring-1 focus:ring-yellow-500"
                                >
                                <button 
                                    type="submit"
                                    class="rounded-lg bg-yellow-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-yellow-600 transition"
                                >
                                    Update
                                </button>
                            </form>

                            {{-- Delete --}}
                            <form action="{{ route('categories.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit"
                                    onclick="return confirm('Yakin mau hapus kategori ini?')"
                                    class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 transition"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
