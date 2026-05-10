<?php

namespace App\Livewire\Pages;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogPage extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedCategory = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->when($this->selectedCategory, fn ($q) => $q->where('category_id', $this->selectedCategory))
            ->latest()
            ->paginate(12);

        return view('livewire.pages.catalog-page', [
            'products' => $products,
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ])->layout('components.layouts.app', [
            'metaTitle' => 'Katalog Produk - Rame Rotan',
            'metaDescription' => 'Jelajahi koleksi furniture rotan berkualitas tinggi dari Rame Rotan.',
        ]);
    }
}
