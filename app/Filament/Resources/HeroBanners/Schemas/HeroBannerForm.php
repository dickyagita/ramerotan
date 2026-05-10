<?php

namespace App\Filament\Resources\HeroBanners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroBannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Banner')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul'),
                        Textarea::make('subtitle')
                            ->rows(2)
                            ->label('Subtitle'),
                        TextInput::make('cta_text')
                            ->maxLength(255)
                            ->label('Teks Tombol CTA'),
                        TextInput::make('cta_url')
                            ->maxLength(255)
                            ->label('URL Tombol CTA'),
                    ])->columns(2),
                Section::make('Media & Pengaturan')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->required()
                            ->directory('banners')
                            ->disk('public')
                            ->label('Gambar Banner'),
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
