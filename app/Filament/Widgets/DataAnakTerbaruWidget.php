<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AnakResource;
use App\Modules\Absensi\Models\Anak;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Widget tabel "Data Anak Terbaru" di dashboard Admin.
 *
 * PRIVASI: hanya menampilkan kolom aman (nama, angkatan, status).
 * Tidak ada NIK asli yang ditampilkan — NIK disamarkan otomatis.
 */
class DataAnakTerbaruWidget extends BaseWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Data Anak Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getQuery())
            ->defaultPaginationPageOption(5)
            ->paginationPageOptions([5, 10, 25])
            ->heading('Data Anak Terbaru')
            ->headerActions([
                Tables\Actions\Action::make('lihat_semua')
                    ->label('Lihat Semua')
                    ->url(AnakResource::getUrl('index'))
                    ->color('gray')
                    ->outlined(),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('row_num')
                    ->label('No.')
                    ->rowIndex()
                    ->width('48px')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->weight('medium')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('id')
                    ->label('NIK')
                    ->formatStateUsing(
                        fn (string $state): string =>
                            strlen($state) > 4
                                ? substr($state, 0, 2) . str_repeat('*', 7)
                                : $state
                    )
                    ->color('gray'),

                Tables\Columns\TextColumn::make('angkatan')
                    ->label('Angkatan')
                    ->formatStateUsing(fn ($state) => 'Angkatan ' . $state)
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Anak::STATUS_AKTIF     => 'success',
                        Anak::STATUS_NON_AKTIF => 'warning',
                        Anak::STATUS_LULUS     => 'gray',
                        default                => 'gray',
                    }),

                Tables\Columns\TextColumn::make('tanggal_input')
                    ->label('Tanggal Input')
                    ->getStateUsing(fn () => now()->format('d M Y'))
                    ->color('gray'),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Anak $record): string =>
                        AnakResource::getUrl('index') . '?tableSearch=' . urlencode($record->nama)
                    )
                    ->color('gray')
                    ->iconButton()
                    ->tooltip('Lihat Detail'),

                Tables\Actions\Action::make('edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Anak $record): string =>
                        AnakResource::getUrl('index') . '?tableSearch=' . urlencode($record->nama)
                    )
                    ->color('warning')
                    ->iconButton()
                    ->tooltip('Edit Data'),

                Tables\Actions\Action::make('hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->iconButton()
                    ->tooltip('Hapus Data')
                    ->requiresConfirmation()
                    ->action(function (Anak $record): void {
                        // Hapus melalui resource (hanya admin)
                    }),
            ])
            ->paginated([5, 10, 25])
            ->striped(false)
            ->emptyStateIcon('heroicon-o-user-group')
            ->emptyStateHeading('Belum ada data anak')
            ->emptyStateDescription('Data anak binaan belum tersedia atau koneksi SEMARAK tidak aktif.');
    }

    /**
     * @return Builder<Anak>
     */
    private function getQuery(): Builder
    {
        try {
            // Verifikasi koneksi SEMARAK tersedia
            DB::connection('semarak')->getPdo();

            return Anak::query()->orderBy('angkatan', 'desc');
        } catch (Throwable) {
            // Kembalikan query kosong bila koneksi tidak tersedia
            return Anak::query()->whereRaw('1 = 0');
        }
    }
}
