<?php
namespace App\Enums;


enum ParteVegetal: string
{
    case TALLO = 'tallo';
    case RAIZ  = 'raiz';
    case HOJA  = 'hoja';
    case FRUTO = 'fruto';

    public function label(): string
    {
        return match($this) {
            self::TALLO => 'Tallo',
            self::RAIZ  => 'Raíz',
            self::HOJA  => 'Hoja',
            self::FRUTO => 'Fruto',
        };
    }

    public static function options(): array
    {
        return array_map(fn(self $e) => $e->value, self::cases());
    }

    public static function toSelect(): array
    {
        $out = [];
        foreach (self::cases() as $e) $out[$e->value] = $e->label();
        return $out;
    }
}