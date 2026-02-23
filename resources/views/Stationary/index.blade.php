@extends('dashboard-layouts.layout')
@section('title','Dashboard Utama')
@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-gray-800">
            Stationary List
        </h1>

        <a 
            href="{{ route('Stationary.create') }}"
            class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
        >
            + Create New Stationary
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">No</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Nama</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Description</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Category</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Price</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Stock</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($stationary as $item)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-800">
                        {{ $item->name }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $item->description }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ optional($item->category)->name ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $item->stock_quantity }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-2">

                            {{-- Edit --}}
                            <a 
                                href="{{ route('Stationary.edit', $item->id) }}"
                                class="rounded-lg bg-yellow-500 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-yellow-600"
                            >
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('Stationary.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit"
                                    onclick="return confirm('Yakin mau hapus data ini?')"
                                    class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-red-700"
                                >
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">
                        Data stationary belum ada.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
