<?php

namespace App\Livewire\Pages;

use App\Models\Product;
use Livewire\Component;

class ProductDetailPage extends Component
{
    public Product $product;

    public function mount(string $slug): void
    {
        $this->product = Product::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function render()
    {
        $relatedProducts = Product::query()
            ->with('category')
            ->where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('livewire.pages.product-detail-page', [
            'relatedProducts' => $relatedProducts,
        ])->layout('components.layouts.app', [
            'metaTitle' => $this->product->meta_title ?? $this->product->name.' - Rame Rotan',
            'metaDescription' => $this->product->meta_description ?? $this->product->description,
        ]);
    }
}
