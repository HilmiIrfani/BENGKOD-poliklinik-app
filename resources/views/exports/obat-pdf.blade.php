@extends('exports.layout', ['judul' => 'Data Obat', 'total' => $obats->count()])

@section('table')
<table>
    <thead>
        <tr>
            <th class="center">No</th>
            <th>Nama Obat</th>
            <th>Kemasan</th>
            <th class="right">Harga</th>
            <th class="right">Stok</th>
        </tr>
    </thead>
    <tbody>
        @forelse($obats as $i => $obat)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->kemasan ?? '-' }}</td>
            <td class="right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
            <td class="right">{{ $obat->stok }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="center">Belum ada data obat</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
