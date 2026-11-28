<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KegiatanResource\Pages;
use App\Modules\Absensi\Models\Kegiatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * CRUD kegiatan harian modul absensi (database `semarak`).
 */
class KegiatanResource extends Resource
{
    protected static ?string $model = Kegiatan::class;

    protected static ?string $modelLabel = 'Kegiatan';

    protected static ?string $pluralModelLabel = 'Kegiatan';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Absensi';

    protected static ?string $slug = 'kegiatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('nama')
                    ->label('Uraian Kegiatan')
                    ->required()
                    ->maxLength(255)
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Baris tabel dimuat menyusul supaya perpindahan dari menu tidak
            // menunggu render seluruh baris + modal aksi.
            ->deferLoading()
            ->defaultSort('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Uraian Kegiatan')
                    ->searchable(isIndividual: false, isGlobal: true)
                    ->wrap(),

                Tables\Columns\TextColumn::make('evaluasi_count')
                    ->label('Nilai')
                    ->counts('evaluasi')
                    ->alignCenter(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalDescription('Menghapus kegiatan juga menghapus nilai evaluasi dan jadwalnya.'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageKegiatan::route('/'),
        ];
    }
}
