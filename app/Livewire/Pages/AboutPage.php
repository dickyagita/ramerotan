<?php

namespace App\Livewire\Pages;

use Livewire\Component;

class AboutPage extends Component
{
    public function render()
    {
        return view('livewire.pages.about-page')
            ->layout('components.layouts.app', [
                'metaTitle' => 'Tentang Kami - Rame Rotan',
                'metaDescription' => 'Mengenal lebih dekat Rame Rotan, industri furniture rotan berkualitas dari Sukoharjo.',
            ]);
    }
}
