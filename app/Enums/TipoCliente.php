<?php
namespace App\Enums;


enum TipoCliente: string
{
    case PRODUCTOR = 'productor';
    case EMPRESA    = 'empresa';

    public function label(): string
    {
        return match($this) {
            self::PRODUCTOR => 'Productor',
            self::EMPRESA    => 'Empresa',
        };
    }

    /** Devuelve solo los values (para enum DB) */
    public static function options(): array
    {
        return array_map(fn(self $e) => $e->value, self::cases());
    }

    /** Útil para selects: [value => label] */
    public static function toSelect(): array
    {
        $out = [];
        foreach (self::cases() as $e) $out[$e->value] = $e->label();
        return $out;
    }
}