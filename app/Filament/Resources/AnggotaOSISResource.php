<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnggotaOSISResource\Pages;
use App\Filament\Resources\AnggotaOSISResource\RelationManagers;
use App\Models\AnggotaOSIS;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnggotaOSISResource extends Resource
{
    protected static ?string $model = AnggotaOSIS::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Anggota OSIS';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')->required(),
                Forms\Components\TextInput::make('jabatan')->required(),
                Forms\Components\FileUpload::make('foto')
                    ->image()
                    ->directory('anggota-osis'),
                Forms\Components\TextInput::make('kelas')->required(),
                Forms\Components\Toggle::make('tampilan')
                    ->label('Tampilkan di Struktur OSIS')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')->rounded(),
                Tables\Columns\TextColumn::make('nama')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('jabatan'),
                Tables\Columns\TextColumn::make('kelas'),
                Tables\Columns\IconColumn::make('tampilan')->boolean(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnggotaOSIS::route('/'),
            'create' => Pages\CreateAnggotaOSIS::route('/create'),
            'edit' => Pages\EditAnggotaOSIS::route('/{record}/edit'),
        ];
    }
}
