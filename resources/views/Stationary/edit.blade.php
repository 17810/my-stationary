@extends('dashboard-layouts.layout')
@section('title','Edit Stationary')
@section('content')

<div class="max-w-3xl mx-auto px-6 py-8">

    {{-- Title --}}
    <h1 class="mb-6 text-2xl font-semibold text-gray-800">
        Edit Stationary
    </h1>

    {{-- Form --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form action="{{ route('Stationary.update', $Stationary->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
                    Nama
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    required
                    placeholder="Nama produk"
                    value="{{ $Stationary->name }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">
                    Deskripsi
                </label>
                <input 
                    type="text" 
                    name="description" 
                    id="description" 
                    required
                    placeholder="Deskripsi produk"
                    value="{{ $Stationary->description }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Kategori --}}
            <div>
                <label for="category_id" class="mb-1 block text-sm font-medium text-gray-700">
                    Kategori
                </label>
                <select 
                    name="category_id" 
                    id="category_id" 
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                    @foreach ($categories as $category)
                        <option 
                            value="{{ $category->id }}" 
                            {{ $Stationary->category_id == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Harga --}}
            <div>
                <label for="price" class="mb-1 block text-sm font-medium text-gray-700">
                    Harga
                </label>
                <input 
                    type="number" 
                    name="price" 
                    id="price" 
                    required
                    placeholder="Harga produk"
                    value="{{ $Stationary->price }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Stok --}}
            <div>
                <label for="stock_quantity" class="mb-1 block text-sm font-medium text-gray-700">
                    Stok
                </label>
                <input 
                    type="number" 
                    name="stock_quantity" 
                    id="stock_quantity" 
                    required
                    placeholder="Jumlah stok produk"
                    value="{{ $Stationary->stock_quantity }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Button --}}
            <div class="pt-4">
                <button 
                    type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    Update Product
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
