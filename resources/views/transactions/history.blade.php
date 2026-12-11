<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="bg-amber-50">

@include('navbar')

<div class="container mx-auto px-6 py-8">

    <div class="bg-white shadow-lg rounded-xl p-6">

        <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
            <span class="material-icons">history</span>
            Riwayat Transaksi
        </h1>

        <div class="overflow-x-auto">

            <table class="w-full border border-gray-300 rounded-lg overflow-hidden">

                <thead>
                    <tr class="bg-amber-700 text-white">
                        <th class="p-3">No</th>
                        <th class="p-3">No Nota</th>
                        <th class="p-3">Produk</th>
                        <th class="p-3">Qty</th>
                        <th class="p-3">Harga Satuan</th>
                        <th class="p-3">Subtotal</th>
                        <th class="p-3">Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($histories as $key => $history)

                    <tr class="border-b hover:bg-amber-50">

                        <td class="p-3 text-center">
                            {{ $key + 1 }}
                        </td>

                        <td class="p-3">
                            {{ $history->transaction->no_nota }}
                        </td>

                        <td class="p-3">
                            {{ $history->product->nama_barang }}
                        </td>

                        <td class="p-3 text-center">
                            {{ $history->qty }}
                        </td>

                        <td class="p-3">
                            Rp {{ number_format($history->harga_satuan,0,',','.') }}
                        </td>

                        <td class="p-3 font-semibold text-green-700">
                            Rp {{ number_format($history->subtotal,0,',','.') }}
                        </td>

                        <td class="p-3">
                            {{ $history->created_at->format('d-m-Y H:i') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center p-5 text-gray-500">
                            Belum ada transaksi.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>