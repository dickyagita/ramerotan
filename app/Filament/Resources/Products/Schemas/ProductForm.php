<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Kategori'),
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->label('Harga'),
                        TextInput::make('size')
                            ->maxLength(255)
                            ->label('Ukuran')
                            ->placeholder('contoh: 80 x 60 x 45 cm'),
                        TextInput::make('material')
                            ->maxLength(255)
                            ->label('Material')
                            ->placeholder('contoh: Rotan Alami'),
                    ])->columns(2),
                Section::make('Deskripsi')
                    ->schema([
                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull()
                            ->label('Deskripsi Produk'),
                    ]),
                Section::make('Gambar Produk')
                    ->schema([
                        FileUpload::make('images')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('products')
                            ->disk('public')
                            ->maxFiles(10)
                            ->label('Gambar'),
                    ]),
                Section::make('Pengaturan')
                    ->schema([
                        Toggle::make('is_featured')
                            ->label('Produk Unggulan'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->label('Aktif'),
                    ])->columns(2),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(255)
                            ->label('Meta Title'),
                        TextInput::make('meta_description')
                            ->maxLength(500)
                            ->label('Meta Description'),
                    ])->columns(2)->collapsible(),
            ]);
    }
}
