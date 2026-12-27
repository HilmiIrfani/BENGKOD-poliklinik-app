@extends('exports.layout', ['judul' => 'Data Dokter', 'total' => $dokters->count()])

@section('table')
<table>
    <thead>
        <tr>
            <th class="center">No</th>
            <th>Nama Dokter</th>
            <th>Email</th>
            <th>No. KTP</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>Poli</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dokters as $i => $dokter)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $dokter->nama }}</td>
            <td>{{ $dokter->email }}</td>
            <td>{{ $dokter->no_ktp ?? '-' }}</td>
            <td>{{ $dokter->no_hp ?? '-' }}</td>
            <td>{{ $dokter->alamat ?? '-' }}</td>
            <td>{{ $dokter->poli->nama_poli ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="center">Belum ada data dokter</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
