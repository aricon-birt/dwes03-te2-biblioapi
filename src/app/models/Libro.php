<?php
// MODELO: representa UN libro (una fila del CSV) con sus campos y tipos.
// Implementa JsonSerializable para que json_encode() sepa cómo convertirlo a JSON.
class Libro implements JsonSerializable
{
    // "Promoción de propiedades" (PHP 8): declara y asigna los atributos en el propio constructor
    public function __construct(
        private int $id,
        private string $titulo,
        private string $autor,
        private string $isbn,
        private string $genero,
        private int $anio,
        private bool $disponible
    ) {}

    // Crea un Libro a partir de un array asociativo (una fila del CSV o el JSON del cliente).
    // En el CSV todo es texto: aquí se convierte cada campo a su tipo correcto.
    public static function fromArray(array $datos): self
    {
        return new self(
            (int) $datos['id'],
            trim($datos['titulo']),
            trim($datos['autor']),
            trim($datos['isbn']),
            trim($datos['genero']),
            (int) $datos['anio'],
            // "true"/"false" (texto del CSV) o true/false (JSON) → booleano real
            filter_var($datos['disponible'], FILTER_VALIDATE_BOOLEAN)
        );
    }

    // Devuelve la fila tal y como se escribe en el CSV (mismo orden que la cabecera)
    public function toCsvRow(): array
    {
        return [
            $this->id, $this->titulo, $this->autor, $this->isbn,
            $this->genero, $this->anio, $this->disponible ? 'true' : 'false',
        ];
    }

    public function getId(): int
    {
        return $this->id;
    }

    // Lo que json_encode() usa al convertir el objeto: los campos con su tipo (anio número, disponible booleano)
    public function jsonSerialize(): array
    {
        return [
            'id'         => $this->id,
            'titulo'     => $this->titulo,
            'autor'      => $this->autor,
            'isbn'       => $this->isbn,
            'genero'     => $this->genero,
            'anio'       => $this->anio,
            'disponible' => $this->disponible,
        ];
    }
}
