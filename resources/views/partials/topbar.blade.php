@php
    $user = auth()->user();
@endphp

<header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <button type="button" @click="sidebarOpen = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div class="hidden sm:flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-600/15">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            <span>Semester: {{ $sharedActiveSemester?->name ?? 'Belum ada semester aktif' }}</span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        {{-- Early Warning Bell (Dosen Wali & Mahasiswa) --}}
        @if (in_array($user->role, ['dosen_wali', 'mahasiswa'], true))
            <div class="relative" x-data="{ openBell: false }">
                <button type="button" @click="openBell = !openBell" @click.away="openBell = false"
                        class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    @if ($sharedUnreadWarningsCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">
                            {{ $sharedUnreadWarningsCount }}
                        </span>
                    @endif
                </button>

                <div x-show="openBell" x-cloak
                     class="absolute right-0 mt-2 w-80 rounded-xl border border-slate-200 bg-white shadow-lg ring-1 ring-black/5 z-50 overflow-hidden">
                    <div class="border-b border-slate-100 px-4 py-2.5 flex items-center justify-between bg-slate-50">
                        <span class="text-xs font-bold text-slate-800">Peringatan Dini ({{ $sharedUnreadWarningsCount }})</span>
                        <span class="text-[11px] text-slate-500">Belum dibaca</span>
                    </div>
                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                        @forelse ($sharedUnreadWarnings as $warning)
                            <div class="p-3 hover:bg-slate-50">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-xs font-semibold {{ $warning->severity === 'critical' ? 'text-rose-700' : 'text-amber-700' }}">
                                        {{ $warning->title }}
                                    </p>
                                </div>
                                <p class="mt-1 text-xs text-slate-600 line-clamp-2">{{ $warning->message }}</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-[10px] text-slate-400">{{ $warning->created_at->diffForHumans() }}</span>
                                    @php
                                        $readRoute = $user->role === 'dosen_wali'
                                            ? route('wali.warnings.read', $warning)
                                            : route('mahasiswa.warnings.read', $warning);
                                    @endphp
                                    <form method="POST" action="{{ $readRoute }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-[11px] font-semibold text-indigo-700 hover:underline">
                                            Tandai dibaca
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-xs text-slate-500">
                                Tidak ada peringatan dini baru.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        {{-- Profile Dropdown --}}
        <div class="relative" x-data="{ openUser: false }">
            <button type="button" @click="openUser = !openUser" @click.away="openUser = false"
                    class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-left hover:bg-slate-50 transition">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-700 text-xs font-bold text-white">
                    {{ strtoupper(mb_substr($user->name, 0, 2)) }}
                </div>
                <div class="hidden sm:block">
                    <p class="text-xs font-semibold text-slate-800 leading-tight">{{ $user->name }}</p>
                    <p class="text-[11px] text-slate-500">{{ $user->nim_nidn }}</p>
                </div>
                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-show="openUser" x-cloak
                 class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg z-50">
                <div class="px-4 py-2 border-b border-slate-100">
                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Profil &amp; Ganti Sandi
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
