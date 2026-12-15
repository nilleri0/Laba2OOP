<?php

declare(strict_types=1);

namespace App\Wiki;

class ResponseParser
{
    public function parse(string $json): array
    {
        $data = json_decode($json, true);
        if (isset($data['error']['info'])) {
            throw new WikiException('Ошибка Википедии: ' . $data['error']['info']);
        }
        if (!isset($data['query']['search'])) {
            throw new WikiException('Не удалось разобрать ответ сервера.');
        }

        $articles = [];
        foreach ($data['query']['search'] as $item) {
            $snippet = $this->cleanText($item['snippet']);
            $articles[] = new Article($item['pageid'], $item['title'], $snippet);
        }
        return $articles;
    }

    private function cleanText(string $html): string
    {
        return html_entity_decode(strip_tags($html));
    }
}
