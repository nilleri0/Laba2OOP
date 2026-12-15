<?php

declare(strict_types=1);

namespace App;

use App\Console\ConsoleInput;
use App\Console\ConsoleOutput;
use App\Wiki\Article;
use App\Wiki\ResponseParser;
use App\Wiki\WikiClient;
use App\Wiki\WikiException;

class WikiApp
{
    private ConsoleInput $input;

    private ConsoleOutput $output;

    private WikiClient $client;

    private ResponseParser $parser;

    private Browser $browser;

    public function __construct()
    {
        $this->input = new ConsoleInput();
        $this->output = new ConsoleOutput();
        $this->client = new WikiClient();
        $this->parser = new ResponseParser();
        $this->browser = new Browser();
    }

    public function run(): void
    {
        while (true) {
            $this->output->showMenu();
            if ($this->input->readNumber('Ваш выбор: ', 1, 2) === 2) {
                break;
            }
            try {
                $this->search();
            } catch (WikiException $e) {
                $this->output->showMessage($e->getMessage());
            }
        }
    }

    private function search(): void
    {
        $query = $this->input->readText('Введите запрос: ');
        $json = $this->client->search($query);
        $articles = $this->parser->parse($json);

        if (count($articles) === 0) {
            $this->output->showMessage('Ничего не найдено.');
            return;
        }

        $this->output->showArticles($articles);
        $number = $this->input->readNumber('Номер статьи: ', 0, count($articles));
        if ($number !== 0) {
            $this->openArticle($articles[$number - 1]);
        }
    }

    private function openArticle(Article $article): void
    {
        $url = $article->getUrl();
        if ($this->browser->open($url)) {
            $this->output->showMessage("Открываю в браузере: {$url}");
        } else {
            $this->output->showMessage("Не удалось открыть браузер. Ссылка: {$url}");
        }
    }
}
