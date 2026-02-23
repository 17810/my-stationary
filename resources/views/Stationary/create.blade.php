@extends('dashboard-layouts.layout')
@section('title','Create New Stationary')
@section('content')

<div class="max-w-3xl mx-auto px-6 py-8">

    {{-- Title --}}
    <h1 class="mb-6 text-2xl font-semibold text-gray-800">
        Create New Stationary
    </h1>

    {{-- Form --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form action="{{ route('Stationary.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
                    Name
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                ></textarea>
            </div>

            {{-- Category --}}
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
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Price --}}
            <div>
                <label for="price" class="mb-1 block text-sm font-medium text-gray-700">
                    Price
                </label>
                <input 
                    type="number" 
                    id="price" 
                    name="price" 
                    step="0.01"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Stock --}}
            <div>
                <label for="stock_quantity" class="mb-1 block text-sm font-medium text-gray-700">
                    Stock Quantity
                </label>
                <input 
                    type="number" 
                    id="stock_quantity" 
                    name="stock_quantity"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            {{-- Button --}}
            <div class="pt-4">
                <button 
                    type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    Create Stationary
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
