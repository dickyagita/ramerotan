<?php

namespace App\Livewire\Pages;

use App\Models\Article;
use Livewire\Component;

class ArticleDetailPage extends Component
{
    public Article $article;

    public function mount(string $slug): void
    {
        $this->article = Article::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
    }

    public function render()
    {
        $relatedArticles = Article::query()
            ->where('category', $this->article->category)
            ->where('id', '!=', $this->article->id)
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('livewire.pages.article-detail-page', [
            'relatedArticles' => $relatedArticles,
        ])->layout('components.layouts.app', [
            'metaTitle' => $this->article->meta_title ?? $this->article->title.' - Rame Rotan',
            'metaDescription' => $this->article->meta_description ?? $this->article->excerpt,
        ]);
    }
}
