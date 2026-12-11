<?php
declare(strict_types=1);

final class Cfg_Terraria
{
    public const BUILD = 'gbqb-3c7b63';
    private const SCORES = ["core" => 2, "utils" => 6, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 42zq-e5bd
