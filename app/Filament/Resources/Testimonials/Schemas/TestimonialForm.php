<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Customer')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama'),
                        TextInput::make('position')
                            ->maxLength(255)
                            ->label('Jabatan / Asal')
                            ->placeholder('contoh: Pemilik Kafe, Yogyakarta'),
                        Select::make('rating')
                            ->options([
                                5 => '⭐⭐⭐⭐⭐ (5)',
                                4 => '⭐⭐⭐⭐ (4)',
                                3 => '⭐⭐⭐ (3)',
                                2 => '⭐⭐ (2)',
                                1 => '⭐ (1)',
                            ])
                            ->default(5)
                            ->label('Rating'),
                        FileUpload::make('avatar')
                            ->image()
                            ->avatar()
                            ->directory('testimonials')
                            ->disk('public')
                            ->label('Foto'),
                    ])->columns(2),
                Section::make('Testimoni')
                    ->schema([
                        Textarea::make('content')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull()
                            ->label('Isi Testimoni'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->label('Aktif'),
                    ]),
            ]);
    }
}
