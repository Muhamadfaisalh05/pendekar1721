{{--
    Panel "Perlu Tindakan" versi card di samping grafik.
    Hanya angka agregat + tautan — tanpa nama/email pengguna.
--}}
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center justify-between gap-2 w-full">
                <span style="font-size:16px; font-weight:700; color:#111827;">Perlu Tindakan</span>
                @if ($totalItem > 0)
                    <span style="
                        background:#fee2e2;
                        color:#991b1b;
                        font-size:11px;
                        font-weight:700;
                        padding:2px 10px;
                        border-radius:999px;
                        white-space:nowrap;
                    ">{{ $totalItem }} item</span>
                @endif
            </div>
        </x-slot>

        <div class="flex flex-col divide-y" style="border-color:#f1f5f9;">

            @forelse ($items as $item)
                <div class="flex items-center gap-3 py-3">

                    {{-- Avatar inisial --}}
                    <div class="flex items-center justify-center rounded-full flex-none text-sm font-bold"
                         style="width:36px; height:36px; background:{{ $item['warna_bg'] }}; color:{{ $item['warna_txt'] }}; flex-shrink:0;">
                        {{ $item['inisial'] }}
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate" style="color:#111827; line-height:1.3;">
                            {{ $item['judul'] }}
                        </p>
                        <p class="text-xs truncate" style="color:#64748b; line-height:1.4;">
                            {{ $item['sub'] }}
                        </p>
                    </div>

                    {{-- Badge --}}
                    <span class="flex-none text-xs font-semibold px-2 py-0.5 rounded-full"
                          style="background:{{ $item['badge_bg'] }}; color:{{ $item['badge_txt'] }}; white-space:nowrap;">
                        {{ $item['badge'] }}
                    </span>

                    {{-- Tombol Lihat --}}
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}"
                           class="flex-none text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                           style="background:#f1f5f9; color:#0b3765; border:1px solid #e2e8f0; white-space:nowrap; text-decoration:none;"
                           onmouseover="this.style.background='#e2e8f0'"
                           onmouseout="this.style.background='#f1f5f9'">
                            Lihat
                        </a>
                    @else
                        <span class="flex-none text-xs px-3 py-1.5 rounded-lg"
                              style="background:#f9fafb; color:#9ca3af; border:1px solid #e5e7eb;">
                            —
                        </span>
                    @endif

                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-8 gap-2">
                    <div style="width:48px; height:48px; background:#f0fdf4; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                        <x-filament::icon icon="heroicon-o-check-circle" class="h-6 w-6" style="color:#22c55e;" />
                    </div>
                    <p class="text-sm font-medium" style="color:#166534;">Semua beres!</p>
                    <p class="text-xs" style="color:#64748b;">Tidak ada item yang perlu tindakan.</p>
                </div>
            @endforelse

        </div>

        @if (count($items) > 0)
            <div class="pt-3 mt-1" style="border-top:1px solid #f1f5f9;">
                <a href="{{ route('filament.admin.resources.users.index') }}"
                   class="flex items-center gap-1 text-xs font-semibold"
                   style="color:#0b3765; text-decoration:none;"
                   onmouseover="this.style.color='#082947'"
                   onmouseout="this.style.color='#0b3765'">
                    Lihat semua
                    <x-filament::icon icon="heroicon-m-arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        @endif

    </x-filament::section>
</x-filament-widgets::widget>
