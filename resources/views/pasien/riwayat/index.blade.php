<x-layouts.app title="Riwayat Pendaftaran">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>

        <a href="{{ route('pasien.daftar') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90
                  text-white rounded-xl text-sm font-semibold transition">
            <i class="fas fa-plus text-sm"></i>
            Daftar Poli
        </a>
    </div>

    {{-- Card Table --}}
    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table w-full">

                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">Tanggal Daftar</th>
                            <th class="px-6 py-4 text-center">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-sm text-slate-700">
                        @forelse($riwayats as $riwayat)
                        @php
                            $jadwal = $riwayat->jadwalPeriksa;
                            $sudahDiperiksa = $riwayat->periksas->isNotEmpty();
                        @endphp
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $jadwal->dokter->poli->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $jadwal->dokter->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $jadwal->hari ?? '-' }}</div>
                                @if($jadwal)
                                <div class="text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                    – {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                </div>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                {{ $riwayat->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold">
                                    {{ $riwayat->no_antrian }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if($sudahDiperiksa)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    Sudah Diperiksa
                                </span>
                                @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                    Menunggu
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if($sudahDiperiksa)
                                <a href="{{ route('pasien.riwayat.show', $riwayat->id) }}" class="inline-flex items-center gap-1 px-3 py-2
                                    bg-primary hover:bg-primary/90 text-white rounded-lg text-xs font-semibold transition">
                                    <i class="fas fa-eye text-xs"></i>
                                    Detail
                                </a>
                                @else
                                <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-16 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada riwayat pendaftaran
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
