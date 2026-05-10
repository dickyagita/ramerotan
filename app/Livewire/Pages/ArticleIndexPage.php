<?php

namespace App\Livewire\Pages;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;

class ArticleIndexPage extends Component
{
    use WithPagination;

    public string $selectedCategory = '';

    public function updatedSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $articles = Article::query()
            ->where('is_published', true)
            ->when($this->selectedCategory, fn ($q) => $q->where('category', $this->selectedCategory))
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.pages.article-index-page', [
            'articles' => $articles,
        ])->layout('components.layouts.app', [
            'metaTitle' => 'Artikel - Rame Rotan',
            'metaDescription' => 'Baca artikel tentang tips furniture, perawatan rotan, desain interior, dan inspirasi rumah.',
        ]);
    }
}
