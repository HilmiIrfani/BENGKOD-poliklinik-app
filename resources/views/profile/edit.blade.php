<x-layouts.app title="Profile">

    @php
        $nama = $user->nama ?? $user->name ?? 'Pengguna';
        $roleStyle = [
            'admin'  => ['label' => 'Administrator', 'icon' => 'fa-user-shield'],
            'dokter' => ['label' => 'Dokter',        'icon' => 'fa-user-doctor'],
            'pasien' => ['label' => 'Pasien',        'icon' => 'fa-hospital-user'],
        ][$user->role] ?? ['label' => ucfirst($user->role ?? 'Pengguna'), 'icon' => 'fa-user'];

        $infos = array_filter([
            ['icon' => 'fa-envelope',      'label' => 'Email',            'value' => $user->email],
            ['icon' => 'fa-id-card',       'label' => 'No. Rekam Medis',  'value' => $user->no_rm],
            ['icon' => 'fa-address-card',  'label' => 'No. KTP',          'value' => $user->no_ktp],
            ['icon' => 'fa-phone',         'label' => 'No. HP',           'value' => $user->no_hp],
            ['icon' => 'fa-hospital',      'label' => 'Poli',             'value' => $user->poli->nama_poli ?? null],
            ['icon' => 'fa-location-dot',  'label' => 'Alamat',           'value' => $user->alamat],
            ['icon' => 'fa-calendar-check','label' => 'Bergabung Sejak',  'value' => $user->created_at?->translatedFormat('d F Y')],
        ], fn ($i) => filled($i['value']));

        $fields = [
            'password_lama' => [
                'label' => 'Password Lama',
                'placeholder' => 'Masukkan password saat ini',
                'autocomplete' => 'current-password',
            ],
            'password_baru' => [
                'label' => 'Password Baru',
                'placeholder' => 'Minimal 6 karakter',
                'autocomplete' => 'new-password',
            ],
            'password_baru_confirmation' => [
                'label' => 'Konfirmasi Password Baru',
                'placeholder' => 'Ulangi password baru',
                'autocomplete' => 'new-password',
            ],
        ];
    @endphp

    {{-- ================= HERO ================= --}}
    <div class="relative overflow-hidden rounded-2xl mb-6 shadow-md
                bg-gradient-to-br from-[#1e2d6b] via-[#2d4499] to-[#1a2d7a]">
        <div class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-32 w-40 h-40 rounded-full bg-white/5"></div>

        <div class="relative px-6 py-7 sm:px-8 flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-20 h-20 shrink-0 rounded-2xl bg-white/15 ring-4 ring-white/20 backdrop-blur
                        flex items-center justify-center text-3xl font-bold text-white">
                {{ strtoupper(substr($nama, 0, 1)) }}
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-widest mb-1">Profil Saya</p>
                <h2 class="text-2xl font-bold text-white truncate">{{ $nama }}</h2>
                <div class="flex flex-wrap items-center gap-2 mt-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                 bg-white/15 text-white border border-white/20">
                        <i class="fas {{ $roleStyle['icon'] }}"></i>
                        {{ $roleStyle['label'] }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs text-indigo-100">
                        <i class="fas fa-envelope"></i> {{ $user->email }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- ================= INFORMASI AKUN ================= --}}
        <div class="lg:col-span-2 card bg-base-100 shadow-sm rounded-2xl border border-slate-200 h-fit">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 leading-tight">Informasi Akun</h3>
                        <p class="text-xs text-slate-500">Data diri yang terdaftar</p>
                    </div>
                </div>

                <ul class="divide-y divide-slate-100">
                    @foreach($infos as $info)
                    <li class="px-6 py-3.5 flex items-start gap-3">
                        <i class="fas {{ $info['icon'] }} w-4 mt-1 text-center text-slate-400"></i>
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500">{{ $info['label'] }}</p>
                            <p class="text-sm font-medium text-slate-800 break-words">{{ $info['value'] }}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- ================= GANTI PASSWORD ================= --}}
        <div class="lg:col-span-3 card bg-base-100 shadow-sm rounded-2xl border border-slate-200 h-fit">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fas fa-key"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 leading-tight">Ganti Password</h3>
                        <p class="text-xs text-slate-500">Gunakan password yang kuat dan tidak dipakai di tempat lain</p>
                    </div>
                </div>

                <div class="px-6 py-6">

                    {{-- Pesan sukses --}}
                    @if(session('password_success'))
                    <div id="pwAlert" class="flex items-start gap-3 mb-6 p-4 rounded-xl border border-green-200 bg-green-50 text-green-800">
                        <i class="fas fa-circle-check mt-0.5 text-green-600"></i>
                        <div class="flex-1 text-sm">
                            <p class="font-semibold">Berhasil!</p>
                            <p>{{ session('password_success') }}</p>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800" aria-label="Tutup">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </div>
                    @endif

                    {{-- Ringkasan error --}}
                    @if($errors->any())
                    <div class="flex items-start gap-3 mb-6 p-4 rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm">
                        <i class="fas fa-triangle-exclamation mt-0.5"></i>
                        <p>Password gagal diganti. Periksa kembali kolom yang ditandai merah.</p>
                    </div>
                    @endif

                    <form action="{{ route('profile.password') }}" method="POST" class="flex flex-col gap-5" novalidate>
                        @csrf
                        @method('PUT')

                        @foreach($fields as $name => $f)
                        <div>
                            <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                {{ $f['label'] }} <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-sm
                                          {{ $errors->has($name) ? 'text-red-400' : 'text-slate-400' }}"></i>

                                <input type="password" id="{{ $name }}" name="{{ $name }}"
                                    placeholder="{{ $f['placeholder'] }}" autocomplete="{{ $f['autocomplete'] }}"
                                    class="w-full pl-11 pr-12 py-2.5 rounded-xl border-2 text-sm transition
                                           focus:outline-none focus:ring-4
                                           {{ $errors->has($name)
                                               ? 'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100'
                                               : 'border-slate-200 focus:border-[#2d4499] focus:ring-indigo-100' }}">

                                <button type="button" data-toggle="{{ $name }}" tabindex="-1"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg
                                           text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
                                    aria-label="Tampilkan password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>

                            @error($name)
                            <p class="flex items-center gap-1.5 text-xs text-red-500 mt-1.5">
                                <i class="fas fa-circle-exclamation"></i>{{ $message }}
                            </p>
                            @enderror

                            {{-- Indikator kekuatan password --}}
                            @if($name === 'password_baru')
                            <div id="strengthBox" class="mt-2.5 hidden">
                                <div class="flex gap-1.5">
                                    @for($i = 0; $i < 4; $i++)
                                    <div class="strength-bar h-1.5 flex-1 rounded-full bg-slate-200 transition-colors"></div>
                                    @endfor
                                </div>
                                <p id="strengthText" class="text-xs mt-1 text-slate-500"></p>
                            </div>
                            @endif

                            {{-- Indikator kecocokan konfirmasi --}}
                            @if($name === 'password_baru_confirmation')
                            <p id="matchText" class="text-xs mt-1.5 hidden"></p>
                            @endif
                        </div>
                        @endforeach

                        {{-- Tips --}}
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600">
                            <p class="font-semibold text-slate-700 mb-2">
                                <i class="fas fa-shield-halved mr-1 text-indigo-500"></i>Ketentuan password baru
                            </p>
                            <ul class="space-y-1">
                                <li data-rule="length"><i class="fas fa-circle text-[6px] align-middle mr-2"></i>Minimal 6 karakter</li>
                                <li data-rule="different"><i class="fas fa-circle text-[6px] align-middle mr-2"></i>Berbeda dari password lama</li>
                                <li><i class="fas fa-circle text-[6px] align-middle mr-2"></i>Disarankan kombinasi huruf besar, angka, dan simbol</li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-1">
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#2d4499] hover:bg-[#1e2d6b]
                                       text-white font-semibold text-sm shadow-sm transition">
                                <i class="fas fa-floppy-disk"></i>
                                Simpan Password
                            </button>
                            <button type="reset"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200
                                       text-slate-600 font-semibold text-sm transition">
                                <i class="fas fa-rotate-left"></i>
                                Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        (function () {
            // Tampilkan / sembunyikan password
            document.querySelectorAll('[data-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(btn.dataset.toggle);
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
                });
            });

            const lama = document.getElementById('password_lama');
            const baru = document.getElementById('password_baru');
            const konf = document.getElementById('password_baru_confirmation');
            const box = document.getElementById('strengthBox');
            const bars = box.querySelectorAll('.strength-bar');
            const strengthText = document.getElementById('strengthText');
            const matchText = document.getElementById('matchText');

            const levels = [
                { text: 'Lemah',       bar: 'bg-red-500',     color: 'text-red-500' },
                { text: 'Cukup',       bar: 'bg-amber-500',   color: 'text-amber-600' },
                { text: 'Kuat',        bar: 'bg-lime-500',    color: 'text-lime-600' },
                { text: 'Sangat Kuat', bar: 'bg-emerald-600', color: 'text-emerald-600' },
            ];
            const barColors = levels.map(l => l.bar);

            function setRule(rule, ok) {
                const li = document.querySelector('[data-rule="' + rule + '"]');
                li.classList.toggle('text-emerald-600', ok);
                li.classList.toggle('font-medium', ok);
            }

            function update() {
                const v = baru.value;

                // Kekuatan
                if (!v) {
                    box.classList.add('hidden');
                } else {
                    let score = 0;
                    if (v.length >= 6) score++;
                    if (v.length >= 10) score++;
                    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
                    if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) score++;
                    const lvl = levels[Math.max(score, 1) - 1];
                    box.classList.remove('hidden');
                    bars.forEach(function (b, i) {
                        b.classList.remove('bg-slate-200', ...barColors);
                        b.classList.add(i < Math.max(score, 1) ? lvl.bar : 'bg-slate-200');
                    });
                    strengthText.className = 'text-xs mt-1 font-medium ' + lvl.color;
                    strengthText.textContent = 'Kekuatan password: ' + lvl.text;
                }

                setRule('length', v.length >= 6);
                setRule('different', v.length > 0 && v !== lama.value);

                // Kecocokan konfirmasi
                if (!konf.value) {
                    matchText.classList.add('hidden');
                } else {
                    const ok = konf.value === v;
                    matchText.className = 'text-xs mt-1.5 font-medium ' + (ok ? 'text-emerald-600' : 'text-red-500');
                    matchText.innerHTML = ok
                        ? '<i class="fas fa-circle-check mr-1"></i>Password cocok'
                        : '<i class="fas fa-circle-xmark mr-1"></i>Password belum cocok';
                }
            }

            [lama, baru, konf].forEach(el => el.addEventListener('input', update));
            baru.form.addEventListener('reset', () => setTimeout(update, 0));
        })();
    </script>
    @endpush

</x-layouts.app>
