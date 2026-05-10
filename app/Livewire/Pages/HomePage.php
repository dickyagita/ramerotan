<?php

namespace App\Livewire\Pages;

use App\Models\HeroBanner;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        return view('livewire.pages.home-page', [
            'banners' => HeroBanner::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'featuredProducts' => Product::query()->with('category')->where('is_featured', true)->where('is_active', true)->take(8)->get(),
            'testimonials' => Testimonial::query()->where('is_active', true)->latest()->take(6)->get(),
        ])->layout('components.layouts.app', [
            'metaTitle' => Setting::get('meta_title', 'Rame Rotan - Furniture Rotan Berkualitas'),
            'metaDescription' => Setting::get('meta_description'),
        ]);
    }
}
