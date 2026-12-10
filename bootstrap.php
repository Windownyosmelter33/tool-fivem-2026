<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'tdvk-6d2a1c';
    private const SCORES = ["core" => 8, "utils" => 5, "misc" => 4];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// atur-2aec
