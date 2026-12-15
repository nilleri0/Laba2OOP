<?php

declare(strict_types=1);

namespace App\Wiki;

class WikiClient
{
    private const SEARCH_URL = 'https://ru.wikipedia.org/w/api.php'
        . '?action=query&list=search&utf8=&format=json&srsearch=';

    private const TIMEOUT = 10;

    public function search(string $query): string
    {
        $curl = curl_init(self::SEARCH_URL . urlencode($query));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_USERAGENT => 'WikiLabaSasha',
            CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA,
        ]);

        $response = curl_exec($curl);
        if ($response === false) {
            throw new WikiException('Ошибка сети: ' . curl_error($curl));
        }

        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if ($status !== 200) {
            throw new WikiException("Сервер вернул ошибку, код {$status}.");
        }
        return $response;
    }
}
