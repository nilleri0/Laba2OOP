<?php

declare(strict_types=1);

namespace App\Console;

class ConsoleInput
{
    public function readLine(string $prompt): string
    {
        echo $prompt;
        $line = fgets(STDIN);
        if ($line === false) {
            echo PHP_EOL;
            exit(0);
        }
        return trim($line);
    }

    public function readText(string $prompt): string
    {
        $text = $this->readLine($prompt);
        while ($text === '') {
            echo 'Запрос не может быть пустым.' . PHP_EOL;
            $text = $this->readLine($prompt);
        }
        return $text;
    }

    public function readNumber(string $prompt, int $minimum, int $maximum): int
    {
        while (true) {
            $value = filter_var($this->readLine($prompt), FILTER_VALIDATE_INT);
            if ($value !== false && $value >= $minimum && $value <= $maximum) {
                return $value;
            }
            echo "Введите целое число от {$minimum} до {$maximum}." . PHP_EOL;
        }
    }
}
