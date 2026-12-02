<h1>Daftar Provinsi Indonesia</h1>

<p>Total: {{ count($provinsi) }} provinsi</p>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Provinsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($provinsi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['name'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>