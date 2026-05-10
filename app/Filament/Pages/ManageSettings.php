<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Website';

    protected static ?string $title = 'Pengaturan Website';

    protected string $view = 'filament.pages.manage-settings';

    protected static ?int $navigationSort = 99;

    /** @var array<string, mixed> */
    public array $data = [];

    public function mount(): void
    {
        $settings = Setting::query()->pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('Informasi Usaha')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Usaha')
                            ->required(),
                        TextInput::make('site_description')
                            ->label('Deskripsi Usaha'),
                        TextInput::make('owner_name')
                            ->label('Pemilik Usaha'),
                    ])->columns(2),
                Section::make('Kontak')
                    ->schema([
                        TextInput::make('phone')
                            ->label('Telepon'),
                        TextInput::make('whatsapp')
                            ->label('WhatsApp'),
                        TextInput::make('email')
                            ->label('Email'),
                        Textarea::make('address')
                            ->label('Alamat')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('working_hours')
                            ->label('Jam Kerja'),
                        TextInput::make('google_maps_url')
                            ->label('URL Google Maps'),
                        Textarea::make('google_maps_embed')
                            ->label('Embed Google Maps')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Sosial Media')
                    ->schema([
                        TextInput::make('facebook')
                            ->label('Facebook URL'),
                        TextInput::make('instagram')
                            ->label('Instagram URL'),
                        TextInput::make('tiktok')
                            ->label('TikTok URL'),
                    ])->columns(2),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Title'),
                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(2),
                    ])->columns(1),
                Section::make('WhatsApp')
                    ->schema([
                        Textarea::make('whatsapp_message')
                            ->label('Pesan Otomatis WhatsApp')
                            ->rows(2),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }
}
