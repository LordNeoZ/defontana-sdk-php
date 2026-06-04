<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model;

/**
 * Base para todos los DTOs del SDK.
 *
 * Los DTOs son contenedores tipados que se construyen con argumentos nombrados, se
 * serializan a array (para enviar como JSON al API) y se pueden reconstruir desde una
 * respuesta del API.
 *
 * Convenciones:
 *   - Todas las propiedades son public para permitir mutación incremental
 *     (ej. añadir líneas de detalle a una venta).
 *   - toArray() omite propiedades null para no enviar campos vacíos al API.
 *   - fromArray() ignora claves desconocidas — el API a veces agrega campos nuevos.
 */
abstract class AbstractModel
{
    /**
     * Serializa el DTO a array listo para JSON-encode.
     *
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        $out = [];
        foreach (get_object_vars($this) as $key => $value) {
            $serialized = self::serializeValue($value);
            if ($serialized === null) {
                continue;
            }
            $out[$key] = $serialized;
        }
        return $out;
    }

    /**
     * Construye una instancia a partir de un array (típicamente de una respuesta API).
     *
     * Las subclases pueden override este método si necesitan deserializar propiedades
     * que contienen otros DTOs o listas de DTOs. La implementación base hace asignación
     * por nombre, dejando los sub-objetos como arrays.
     *
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $instance = new static();
        foreach ($data as $key => $value) {
            if (property_exists($instance, $key)) {
                $instance->{$key} = $value;
            }
        }
        return $instance;
    }

    /**
     * @return mixed|null Retorna null si el valor debe omitirse en toArray().
     */
    private static function serializeValue(mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }
        if ($value instanceof self) {
            $arr = $value->toArray();
            return $arr === [] ? null : $arr;
        }
        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $serialized = self::serializeValue($v);
                if ($serialized === null) {
                    continue;
                }
                $out[$k] = $serialized;
            }
            return $out === [] ? null : $out;
        }
        return $value;
    }
}
