<!DOCTYPE html>
<html>
<head>
    <title>Status Lahan Parkir</title>
    <style>
        body { font-family: Arial; }
        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
        .KOSONG {
            color: green;
            font-weight: bold;
        }
        .TERISI {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>🅿️ Status Lahan Parkir</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Lahan</th>
        <th>Status</th>
    </tr>

    @forelse ($lahan as $l)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $l->nama_lahan }}</td>
            <td class="{{ $l->status }}">{{ $l->status }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="3">Data lahan belum tersedia</td>
        </tr>
    @endforelse
</table>

</body>
</html>
