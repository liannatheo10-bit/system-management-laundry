<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Karyawan</title>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #eee;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>

@php
    $no = 1;
@endphp

<body>

<h2>Laporan Pekerjaan Karyawan</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Karyawan</th>
            <th>Total Order</th>
            <th>Total Nominal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $i => $row)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $row->nama_karyawan }}</td>
            <td>{{ $row->total_order }}</td>
            <td class="text-right">
                Rp {{ number_format($row->total_nominal, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<p style="margin-top:15px;font-size:11px;">
    Dicetak: {{ now()->format('d-m-Y H:i') }}
</p>

</body>
</html>
