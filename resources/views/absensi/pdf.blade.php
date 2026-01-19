<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Karyawan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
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
            background: #f2f2f2;
            text-align: center;
        }
        h3 {
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<h3>LAPORAN ABSENSI KARYAWAN</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Karyawan</th>
            <th>Tanggal</th>
            <th>Masuk</th>
            <th>Pulang</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absensis as $a)
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $a->karyawan->user->name }}</td>
            <td align="center">{{ $a->date }}</td>
            <td align="center">{{ $a->check_in }}</td>
            <td align="center">{{ $a->check_out ?? '-' }}</td>
            <td align="center">{{ $a->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
