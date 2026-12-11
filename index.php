<?php
declare(strict_types=1);

final class Cfg_Terraria
{
    public const BUILD = 'gbqb-3c7b63';
    private const SCORES = ["core" => 8, "utils" => 3, "misc" => 7];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 9uec-14cd
