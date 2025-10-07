<?php
namespace App\Enums;


enum TipoMuestra: string
{
    case SUELO   = 'suelo';
    case SEMILLA = 'semilla';
    case VEGETAL = 'vegetal';
    case INSECTO = 'insecto';
    case ACARO   = 'acaro';

    public function label(): string
    {
        return match($this) {
            self::SUELO   => 'Suelo',
            self::SEMILLA => 'Semilla',
            self::VEGETAL => 'Vegetal',
            self::INSECTO => 'Insecto',
            self::ACARO   => 'Ácaro',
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