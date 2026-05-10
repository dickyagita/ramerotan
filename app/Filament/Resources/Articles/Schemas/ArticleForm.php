<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Artikel')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? '')))
                            ->label('Judul'),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('category')
                            ->options([
                                'tips' => 'Tips Furniture',
                                'perawatan' => 'Perawatan Rotan',
                                'desain' => 'Desain Interior',
                                'inspirasi' => 'Inspirasi Rumah',
                            ])
                            ->label('Kategori'),
                        FileUpload::make('image')
                            ->image()
                            ->directory('articles')
                            ->disk('public')
                            ->label('Gambar Utama'),
                    ])->columns(2),
                Section::make('Konten')
                    ->schema([
                        Textarea::make('excerpt')
                            ->rows(2)
                            ->columnSpanFull()
                            ->label('Ringkasan'),
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->label('Konten'),
                    ]),
                Section::make('Publikasi')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Dipublikasikan'),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi'),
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
