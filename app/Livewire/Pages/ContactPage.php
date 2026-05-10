<?php

namespace App\Livewire\Pages;

use Livewire\Component;

class ContactPage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    public bool $submitted = false;

    /**
     * @var array<string, string>
     */
    protected array $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required',
        'message' => 'required|min:10',
    ];

    public function submit(): void
    {
        $this->validate();

        $this->submitted = true;
        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.pages.contact-page')
            ->layout('components.layouts.app', [
                'metaTitle' => 'Kontak - Rame Rotan',
                'metaDescription' => 'Hubungi Rame Rotan untuk informasi produk, pemesanan, dan konsultasi furniture rotan.',
            ]);
    }
}
