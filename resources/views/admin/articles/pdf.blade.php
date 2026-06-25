<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
}

.header{
    text-align:center;
    margin-bottom:20px;
}

.header h2{
    margin:0;
}

.header p{
    margin:4px 0;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
}

table th{
    background:#eeeeee;
}

.footer{
    margin-top:20px;
    text-align:right;
}

</style>

</head>
<body>

<div class="header">

    <h2>PT ALTO SENTOSA</h2>

    <p>Laporan Data Artikel</p>

    <p>
        Tanggal Cetak :
        {{ date('d-m-Y H:i') }}
    </p>

</div>

<table>

    <thead>

        <tr>

            <th width="50">
                No
            </th>

            <th>
                Judul Artikel
            </th>

            <th width="180">
                Tanggal
            </th>

        </tr>

    </thead>

    <tbody>

        @foreach($articles as $article)

        <tr>

            <td>
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $article->title }}
            </td>

            <td>
                {{ $article->created_at->format('d-m-Y') }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

<div class="footer">

    Total Artikel :
    {{ $articles->count() }}

</div>

</body>
</html>
