<?php

namespace App\Filament\Widgets;

use App\Enums\UserStatus;
use App\Filament\Resources\UserResource;
use App\Services\DasborAdminService;
use App\Support\SchemaGuard;
use Filament\Widgets\Widget;

/**
 * Panel "Perlu Tindakan" versi dashboard card — tampil di samping grafik.
 * Hanya berisi angka agregat dan tautan, tanpa data pribadi.
 */
class PerluTindakanCardWidget extends Widget
{
    protected static string $view = 'filament.widgets.perlu-tindakan-card';

    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    // Kolom 1 dari 3 (grafik ambil 2, panel ini 1)
    protected int|string|array $columnSpan = 1;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $data   = app(DasborAdminService::class)->ringkasan();
        $perlu  = $data['perlu_tindakan'];

        $items = [];

        // Item 1: Akun Draft
        if ($perlu['draft'] > 0) {
            $items[] = [
                'inisial'   => 'D',
                'warna_bg'  => '#fef3c7',
                'warna_txt' => '#92400e',
                'judul'     => 'Akun Draft',
                'sub'       => $perlu['draft'] . ' akun menunggu kelulusan',
                'badge'     => 'Draft',
                'badge_bg'  => '#fef9c3',
                'badge_txt' => '#854d0e',
                'url'       => UserResource::getUrl('index', [
                    'tableFilters' => ['status' => ['value' => UserStatus::Draft->value]],
                ]),
            ];
        }

        // Item 2: Migrasi tertunda
        if ($perlu['migrasi_tertunda']) {
            $items[] = [
                'inisial'   => 'M',
                'warna_bg'  => '#fee2e2',
                'warna_txt' => '#991b1b',
                'judul'     => 'Migrasi Tertunda',
                'sub'       => 'Jalankan php artisan migrate',
                'badge'     => 'Peringatan',
                'badge_bg'  => '#fee2e2',
                'badge_txt' => '#991b1b',
                'url'       => null,
            ];
        }

        // Item 3: Anak tanpa akun
        if ($perlu['anak_tanpa_akun'] !== null && $perlu['anak_tanpa_akun'] > 0) {
            $items[] = [
                'inisial'   => 'A',
                'warna_bg'  => '#dbeafe',
                'warna_txt' => '#1e40af',
                'judul'     => 'Anak Tanpa Akun',
                'sub'       => $perlu['anak_tanpa_akun'] . ' binaan aktif belum tertaut',
                'badge'     => 'Perlu Tindakan',
                'badge_bg'  => '#fef3c7',
                'badge_txt' => '#92400e',
                'url'       => SchemaGuard::usersPunyaTautanAnak()
                    ? \App\Filament\Resources\AnakResource::getUrl('index', [
                        'tableFilters' => ['tanpa_akun' => ['isActive' => 1]],
                    ])
                    : \App\Filament\Resources\AnakResource::getUrl('index'),
            ];
        }

        $totalItem = count($items);

        return [
            'items'      => $items,
            'totalItem'  => $totalItem,
        ];
    }
}
