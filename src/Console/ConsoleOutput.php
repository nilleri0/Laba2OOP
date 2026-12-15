<?php

declare(strict_types=1);

namespace App\Console;

class ConsoleOutput
{
    public function showMenu(): void
    {
        echo PHP_EOL . 'Поиск в Википедии' . PHP_EOL;
        echo '1. Найти статью' . PHP_EOL;
        echo '2. Выход' . PHP_EOL;
    }

    public function showMessage(string $message): void
    {
        echo $message . PHP_EOL;
    }

    public function showArticles(array $articles): void
    {
        echo PHP_EOL . 'Результаты поиска:' . PHP_EOL;
        foreach ($articles as $index => $article) {
            echo ($index + 1) . '. ' . $article->getTitle() . PHP_EOL;
            echo '   ' . $article->getSnippet() . PHP_EOL;
        }
        echo '0. Вернуться в меню' . PHP_EOL;
    }
}
