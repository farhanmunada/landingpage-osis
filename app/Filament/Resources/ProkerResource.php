<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProkerResource\Pages;
use App\Models\Proker;
use App\Models\ProkerCategory;
use App\Models\ProkerTag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProkerResource extends Resource
{
    protected static ?string $model = Proker::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Proker';
    protected static ?string $pluralModelLabel = 'Prokers';
    protected static ?string $navigationGroup = 'ProkerCategories';
    protected static ?int $navigationSort = 2;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('judul')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),

                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(Proker::class, 'slug', ignoreRecord: true),

                Forms\Components\Textarea::make('deskripsi')->rows(4),

                Forms\Components\FileUpload::make('foto')
                    ->image()
                    ->directory('prokers')
                    ->nullable(),

                Forms\Components\Select::make('status')
                    ->options([
                        'akan datang' => 'Akan Datang',
                        'berjalan' => 'Berjalan',
                        'selesai' => 'Selesai',
                    ])
                    ->default('akan datang')
                    ->required(),

                Forms\Components\DatePicker::make('tanggal_mulai'),
                Forms\Components\DatePicker::make('tanggal_selesai'),

                // Relasi Kategori
                Forms\Components\MultiSelect::make('categories')
                    ->relationship('categories', 'name')
                    ->placeholder('Pilih kategori')
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('Nama Kategori'),
                    ]),

                Forms\Components\MultiSelect::make('tags')
                    ->relationship('tags', 'name')
                    ->placeholder('Pilih tag')
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('Nama Tag'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')->searchable()->sortable(),
                Tables\Columns\ImageColumn::make('foto')->label('Cover'),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('tanggal_mulai')->date()->sortable(),
                Tables\Columns\TextColumn::make('tanggal_selesai')->date()->sortable(),
                Tables\Columns\TextColumn::make('categories.name')
                    ->label('Kategori')
                    ->toggleable()
                    ->limit(2),
                Tables\Columns\TextColumn::make('tags.name')
                    ->label('Tag')
                    ->toggleable()
                    ->limit(2),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Relation manager bisa ditambahkan di sini jika perlu
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProkers::route('/'),
            'create' => Pages\CreateProker::route('/create'),
            'edit' => Pages\EditProker::route('/{record}/edit'),
        ];
    }
}
