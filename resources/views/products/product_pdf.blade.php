<!DOCTYPE html>
<html>
<head>
    <title>Laporan Produk Petshop</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #4E342E;
            margin: 25px;
        }

        .header{
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #8D6E63;
        }

        .title{
            font-size: 24px;
            font-weight: bold;
            color: #5D4037;
            margin-bottom: 5px;
        }

        .subtitle{
            font-size: 12px;
            color: #8D6E63;
        }

        .info{
            margin-bottom: 15px;
            color: #6D4C41;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead{
            background-color: #8D6E63;
            color: white;
        }

        th{
            padding: 10px;
            border: 1px solid #6D4C41;
            text-align: center;
        }

        td{
            padding: 8px;
            border: 1px solid #BCAAA4;
        }

        tbody tr:nth-child(even){
            background-color: #F5F5F5;
        }

        tbody tr:nth-child(odd){
            background-color: #FFF8F0;
        }

        .text-center{
            text-align: center;
        }

        .text-right{
            text-align: right;
        }

        .footer{
            margin-top: 30px;
            text-align: right;
            color: #6D4C41;
            font-size: 11px;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="title">LAPORAN DATA PRODUK PETSHOP</div>
    <div class="subtitle">
        Dicetak secara otomatis oleh sistem
    </div>
</div>

<div class="info">
    Tanggal Cetak :
    {{ date('d F Y') }}
</div>

<table>
    <thead>
        <tr>
            <th width="8%">No</th>
            <th width="28%">Nama Produk</th>
            <th width="18%">Harga</th>
            <th width="12%">Stok</th>
            <th width="34%">Deskripsi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $key => $p)
        <tr>
            <td class="text-center">{{ $key + 1 }}</td>
            <td>{{ $p->nama_barang }}</td>
            <td class="text-right">
                Rp {{ number_format($p->harga,0,',','.') }}
            </td>
            <td class="text-center">{{ $p->stock }}</td>
            <td>{{ $p->deskripsi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Petshop Management System
</div>

</body>
</html>