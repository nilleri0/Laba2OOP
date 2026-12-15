<?php

declare(strict_types=1);

namespace App\Wiki;

class Article
{
    private const PAGE_URL = 'https://ru.wikipedia.org/w/index.php?curid=';

    private int $pageId;

    private string $title;

    private string $snippet;

    public function __construct(int $pageId, string $title, string $snippet)
    {
        $this->pageId = $pageId;
        $this->title = $title;
        $this->snippet = $snippet;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSnippet(): string
    {
        return $this->snippet;
    }

    public function getUrl(): string
    {
        return self::PAGE_URL . $this->pageId;
    }
}
