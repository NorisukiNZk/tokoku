<?php

namespace App\PanelAdmin\MenuData\Toko;

use App\PanelAdmin\MenuData\Toko\KategoriResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class KategoriResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $slug = 'categories';
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Katalog & Rakit PC';
    protected static ?string $navigationLabel = 'Kategori Barang';
    protected static ?string $modelLabel = 'Kategori';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Kategori')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
            Forms\Components\TextInput::make('slug')
                ->label('Slug URL')
                ->required()
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('component_slot')
                ->label('Slot Rakit PC')
                ->options(Category::COMPONENT_SLOTS)
                ->placeholder('Bukan komponen rakitan'),
            Forms\Components\TextInput::make('sort_order')
                ->label('Urutan Tampil')
                ->numeric()
                ->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('component_slot')
                    ->label('Slot Rakit PC')
                    ->formatStateUsing(fn (?string $state) => $state ? (Category::COMPONENT_SLOTS[$state] ?? $state) : 'Non-Komponen')
                    ->badge(),
                Tables\Columns\TextColumn::make('products_count')
                    ->counts('products')
                    ->label('Jumlah Barang'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\KelolaKategori::route('/'),
        ];
    }
}
