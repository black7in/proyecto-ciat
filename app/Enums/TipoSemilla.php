<?php
namespace App\Enums;


enum TipoSemilla: string
{
    case GRANDE  = 'grande';
    case MEDIANA = 'mediana';
    case PEQUENA = 'pequena'; // value sin ñ; el label lleva tilde/ñ

    public function label(): string
    {
        return match($this) {
            self::GRANDE  => 'Grande',
            self::MEDIANA => 'Mediana',
            self::PEQUENA => 'Pequeña',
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