<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Galeri')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul'),
                        Select::make('category')
                            ->options([
                                'workshop' => 'Workshop',
                                'produksi' => 'Produksi',
                                'pengiriman' => 'Pengiriman',
                                'hasil' => 'Hasil Produksi',
                            ])
                            ->label('Kategori'),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Deskripsi'),
                    ])->columns(2),
                Section::make('Media & Pengaturan')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->required()
                            ->directory('galleries')
                            ->disk('public')
                            ->label('Gambar'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->label('Urutan'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->label('Aktif'),
                    ])->columns(2),
            ]);
    }
}
