<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ATK Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-orange-500 text-white">
    <div class="mx-auto max-w-7xl px-6 py-3 flex items-center justify-between">
        <h1 class="text-xl font-bold">ATK<span class="text-yellow-200">Store</span></h1>
        <div class="flex gap-4 text-sm">
            @auth
                <span>{{ auth()->user()->name }}</span>
            @else
                <a href="#" class="hover:underline">Login</a>
            @endauth
        </div>
    </div>
</nav>

<div class="mx-auto max-w-7xl px-6 mt-10 mb-10">
    <h3 class="mb-4 text-lg font-semibold text-gray-800">Rekomendasi Produk</h3>

    <div class="grid grid-cols-6 gap-4">
        @foreach ($Stationary as $item)
        <div class="rounded-xl bg-white p-3 shadow-sm hover:shadow-md transition">
            <div class="h-36 bg-gray-200 rounded-lg mb-3"></div>

            <h4 class="text-sm text-gray-800">
                {{ $item->name }}
            </h4>

            <p class="mt-1 text-sm font-semibold text-orange-600">
                Rp {{ number_format($item->price,0,',','.') }}
            </p>

            <button 
                onclick="openModal('{{ $item->id }}','{{ $item->name }}','{{ $item->price }}')"
                class="mt-2 w-full bg-orange-500 text-white py-1 rounded-lg text-sm hover:bg-orange-600 transition">
                Beli
            </button>
        </div>
        @endforeach
    </div>
</div>

<!-- MODAL -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl p-6 relative">

        <button onclick="closeModal()" 
            class="absolute top-3 right-3 text-gray-500 hover:text-red-500">
            ✕
        </button>

        <h2 class="text-lg font-semibold mb-4">Form Order</h2>

        <form action="{{ route('order.make') }}" method="POST" class="space-y-3">
            @csrf

            <!-- hidden product_id -->
            <input type="hidden" name="product_id" id="modalProductId">

            <div>
                <label class="text-sm">Nama Produk</label>
                <input type="text" id="modalProduct" 
                    class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-100" readonly>
            </div>

            <div>
                <label class="text-sm">Harga</label>
                <input type="text" id="modalPrice" 
                    class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-100" readonly>
            </div>

            <div>
                <label class="text-sm">Jumlah</label>
                <input type="number" name="qty" min="1" required
                    class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="text-sm">Metode Pembayaran</label>
                <select name="payment" required
                    class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">-- Pilih --</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                    <option value="cod">COD</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600">
                Konfirmasi
            </button>

        </form>
    </div>
</div>

<script>
function openModal(id, name, price) {
    document.getElementById('modalProductId').value = id;
    document.getElementById('modalProduct').value = name;
    document.getElementById('modalPrice').value = "Rp " + price;
    document.getElementById('orderModal').classList.remove('hidden');
    document.getElementById('orderModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('orderModal').classList.add('hidden');
    document.getElementById('orderModal').classList.remove('flex');
}
</script>

</body>
</html>
