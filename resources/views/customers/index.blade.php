@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-6xl mx-auto p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Customers List</h1>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded overflow-hidden">
            <thead class="bg-sky-200">
                <tr>
                    <th class="border px-4 py-2 text-left">No</th>
                    <th class="border px-4 py-2 text-left">Nama</th>
                    <th class="border px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $item)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">
                        {{ $loop->iteration }}
                    </td>
                    <td class="border px-4 py-2">
                        {{ $item->name }}
                    </td>
                    <td class="border px-4 py-2 flex gap-2">
                        <form action="{{ route('customers.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection