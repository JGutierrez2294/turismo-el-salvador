<?php

namespace App\Models;

class Lugar
{
    private static function dataPath(): string
    {
        return database_path('data/lugares.json');
    }

    private static function contactsPath(): string
    {
        return database_path('data/contactos.json');
    }

    public static function all(): array
    {
        $path = self::dataPath();

        if (!file_exists($path)) {
            return [];
        }

        $content = file_get_contents($path);
        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $lugar) {
            if (($lugar['slug'] ?? '') === $slug) {
                return $lugar;
            }
        }

        return null;
    }

    public static function filter(?string $categoria = null, ?string $buscar = null): array
    {
        $lugares = self::all();

        return array_values(array_filter($lugares, function (array $lugar) use ($categoria, $buscar) {
            $coincideCategoria = empty($categoria) || ($lugar['categoria'] ?? '') === $categoria;

            $texto = mb_strtolower(($lugar['titulo'] ?? '') . ' ' . ($lugar['departamento'] ?? ''));
            $coincideBusqueda = empty($buscar) || str_contains($texto, mb_strtolower(trim($buscar)));

            return $coincideCategoria && $coincideBusqueda;
        }));
    }

    public static function categories(): array
    {
        $categorias = array_map(fn ($lugar) => $lugar['categoria'] ?? '', self::all());
        $unicas = array_values(array_unique(array_filter($categorias)));
        sort($unicas);

        return $unicas;
    }

    public static function saveContact(array $data): void
    {
        $path = self::contactsPath();
        $contactos = [];

        if (file_exists($path)) {
            $decoded = json_decode(file_get_contents($path), true);
            if (is_array($decoded)) {
                $contactos = $decoded;
            }
        }

        $contactos[] = [
            'id' => count($contactos) + 1,
            'nombre' => $data['nombre'],
            'correo' => $data['correo'],
            'lugar_interes' => $data['lugar_interes'],
            'mensaje' => $data['mensaje'],
            'fecha_envio' => now()->toDateTimeString(),
        ];

        file_put_contents($path, json_encode($contactos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
