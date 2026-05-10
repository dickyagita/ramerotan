<?php

namespace App\Livewire\Pages;

use App\Models\Gallery;
use Livewire\Component;

class GalleryPage extends Component
{
    public string $selectedCategory = '';

    public function render()
    {
        $galleries = Gallery::query()
            ->where('is_active', true)
            ->when($this->selectedCategory, fn ($q) => $q->where('category', $this->selectedCategory))
            ->orderBy('sort_order')
            ->get();

        return view('livewire.pages.gallery-page', [
            'galleries' => $galleries,
        ])->layout('components.layouts.app', [
            'metaTitle' => 'Galeri - Rame Rotan',
            'metaDescription' => 'Lihat galeri workshop, proses produksi, dan hasil furniture rotan berkualitas dari Rame Rotan.',
        ]);
    }
}
