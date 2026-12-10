<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'tdvk-6d2a1c';
    private const SCORES = ["core" => 2, "utils" => 6, "misc" => 1];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 98np-7989
