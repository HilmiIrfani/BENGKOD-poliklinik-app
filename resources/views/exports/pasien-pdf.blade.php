@extends('exports.layout', ['judul' => 'Data Pasien', 'total' => $pasiens->count()])

@section('table')
<table>
    <thead>
        <tr>
            <th class="center">No</th>
            <th>No. RM</th>
            <th>Nama Pasien</th>
            <th>Email</th>
            <th>No. KTP</th>
            <th>No. HP</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $i => $pasien)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $pasien->no_rm ?? '-' }}</td>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->email }}</td>
            <td>{{ $pasien->no_ktp ?? '-' }}</td>
            <td>{{ $pasien->no_hp ?? '-' }}</td>
            <td>{{ $pasien->alamat ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="center">Belum ada data pasien</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
