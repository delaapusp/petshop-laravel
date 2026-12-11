<!DOCTYPE html>
<html>
<head>
    <title>Input Transaksi</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>

<body class="bg-amber-50">

    @include('navbar')

    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-lg mt-10 border border-amber-200">

        <h1 class="text-2xl font-bold text-amber-800 mb-6 flex items-center gap-2">
            <span class="material-icons">shopping_cart</span>
            Input Transaksi
        </h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @error('qty_error')
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $message }}
            </div>
        @enderror

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-amber-900 font-medium mb-2">
                    Pilih Produk
                </label>

                <select
                    name="product_id"
                    class="w-full border border-amber-300 rounded-lg p-3 bg-amber-50 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    required
                >
                    <option value="">-- Pilih Item --</option>

                    @foreach($products as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->nama_barang }}
                            (Stok: {{ $p->stok }})
                            - Rp {{ number_format($p->harga,0,',','.') }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-6">
                <label class="block text-amber-900 font-medium mb-2">
                    Jumlah
                </label>

                <input
                    type="number"
                    name="qty"
                    value="1"
                    min="1"
                    class="w-full border border-amber-300 rounded-lg p-3 bg-amber-50 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    required
                >
            </div>

            <button
                type="submit"
                class="w-full bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-lg font-semibold flex items-center justify-center gap-2 transition"
            >
                <span class="material-icons">save</span>
                Simpan Transaksi
            </button>

        </form>

    </div>

</body>
</html>