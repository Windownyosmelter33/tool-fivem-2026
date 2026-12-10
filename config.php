<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'tdvk-6d2a1c';
    private const SCORES = ["core" => 3, "utils" => 6, "misc" => 5];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 4z8u-f3a8
