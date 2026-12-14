@php
    $user = auth()->user();
@endphp

<header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-paper-50/95 px-4 backdrop-blur-sm sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <button type="button" @click="sidebarOpen = true" class="rounded-md p-2 text-ink-600 hover:bg-paper-200 lg:hidden" aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div class="hidden items-center gap-2 rounded-md border border-slate-300 bg-paper-50 px-3 py-1.5 text-xs sm:flex">
            <span class="h-1.5 w-1.5 rounded-full bg-moss-500" aria-hidden="true"></span>
            <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-ink-500">Semester</span>
            <span class="tabular font-semibold text-ink-800">{{ $sharedActiveSemester?->name ?? 'Belum ada semester aktif' }}</span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        {{-- Early Warning Bell (Dosen Wali & Mahasiswa) --}}
        @if (in_array($user->role, ['dosen_wali', 'mahasiswa'], true))
            <div class="relative" x-data="{ openBell: false }">
                <button type="button" @click="openBell = !openBell" @click.away="openBell = false"
                        class="relative rounded-md p-2 text-ink-500 transition-colors hover:bg-paper-200 hover:text-ink-800" aria-label="Peringatan dini">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    @if ($sharedUnreadWarningsCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-seal-600 px-1 text-[10px] font-bold text-paper-50 tabular">
                            {{ $sharedUnreadWarningsCount }}
                        </span>
                    @endif
                </button>

                <div x-show="openBell" x-cloak
                     class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-ledger border border-slate-300 bg-paper-50 shadow-lift">
                    <div class="flex items-center justify-between border-b border-slate-200 bg-paper-100 px-4 py-2.5">
                        <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-ink-700">Peringatan Dini ({{ $sharedUnreadWarningsCount }})</span>
                        <span class="text-[10px] uppercase tracking-[0.1em] text-ink-500">Belum dibaca</span>
                    </div>
                    <div class="max-h-72 divide-y divide-slate-200 overflow-y-auto">
                        @forelse ($sharedUnreadWarnings as $warning)
                            <div class="p-3 hover:bg-paper-100">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-xs font-semibold {{ $warning->severity === 'critical' ? 'text-seal-700' : 'text-ochre-700' }}">
                                        {{ $warning->title }}
                                    </p>
                                </div>
                                <p class="mt-1 text-xs text-ink-600 line-clamp-2">{{ $warning->message }}</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-[10px] text-ink-400">{{ $warning->created_at->diffForHumans() }}</span>
                                    @php
                                        $readRoute = $user->role === 'dosen_wali'
                                            ? route('wali.warnings.read', $warning)
                                            : route('mahasiswa.warnings.read', $warning);
                                    @endphp
                                    <form method="POST" action="{{ $readRoute }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-[10px] font-semibold uppercase tracking-[0.08em] text-navy-700 hover:underline">
                                            Tandai dibaca
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-xs text-ink-500">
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
                    class="flex items-center gap-2.5 rounded-md border border-slate-300 bg-paper-50 px-2.5 py-1.5 text-left transition-colors hover:bg-paper-100">
                <div class="flex h-8 w-8 -rotate-2 items-center justify-center rounded-[4px] bg-navy-800 text-[11px] font-bold text-paper-50">
                    {{ strtoupper(mb_substr($user->name, 0, 2)) }}
                </div>
                <div class="hidden sm:block">
                    <p class="text-xs font-semibold leading-tight text-ink-900">{{ $user->name }}</p>
                    <p class="tabular text-[10px] text-ink-500">{{ $user->nim_nidn }}</p>
                </div>
                <svg class="h-4 w-4 text-ink-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-show="openUser" x-cloak
                 class="absolute right-0 z-50 mt-2 w-52 overflow-hidden rounded-ledger border border-slate-300 bg-paper-50 py-1.5 shadow-lift">
                <div class="border-b border-slate-200 px-4 py-2">
                    <p class="truncate text-xs font-semibold text-ink-900">{{ $user->name }}</p>
                    <p class="truncate text-[10px] text-ink-500">{{ $user->email }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-medium text-ink-700 hover:bg-paper-100">
                    Profil &amp; Ganti Sandi
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 text-left text-xs font-semibold text-seal-700 hover:bg-seal-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
