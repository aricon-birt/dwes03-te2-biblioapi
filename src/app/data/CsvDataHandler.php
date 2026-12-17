<?php
// DATA HANDLER: la ÚNICA clase que toca el fichero CSV.
// El controlador le pide datos; nunca abre el fichero él mismo.
class CsvDataHandler
{
    private const CABECERA = ['id', 'titulo', 'autor', 'isbn', 'genero', 'anio', 'disponible'];

    public function __construct(private string $fichero) {}

    // LEER todos → array de objetos Libro
    public function findAll(): array
    {
        if (!file_exists($this->fichero)) {
            return [];
        }
        $libros = [];
        $h = fopen($this->fichero, 'r');
        $cabecera = fgetcsv($h);                       // 1.ª fila: nombres de los campos
        while (($fila = fgetcsv($h)) !== false) {
            if ($fila === [null]) {
                continue;                              // fgetcsv devuelve [null] en líneas vacías
            }
            // array_combine junta cabecera y fila: ['id' => '1', 'titulo' => 'El Quijote', ...]
            $libros[] = Libro::fromArray(array_combine($cabecera, $fila));
        }
        fclose($h);
        return $libros;
    }

    // LEER uno → Libro o null si no existe
    public function findById(int $id): ?Libro
    {
        foreach ($this->findAll() as $libro) {
            if ($libro->getId() === $id) {
                return $libro;
            }
        }
        return null;
    }

    // AÑADIR → genera el id (último id + 1), guarda y devuelve el libro creado
    public function create(array $datos): Libro
    {
        $libros = $this->findAll();
        $ids = array_map(fn(Libro $l) => $l->getId(), $libros);
        $datos['id'] = $ids ? max($ids) + 1 : 1;       // el cliente NO envía el id

        $nuevo = Libro::fromArray($datos);
        $libros[] = $nuevo;
        $this->saveAll($libros);
        return $nuevo;
    }

    // MODIFICAR → sustituye los datos del libro con ese id; null si no existe
    public function update(int $id, array $datos): ?Libro
    {
        $libros = $this->findAll();
        foreach ($libros as $i => $libro) {
            if ($libro->getId() === $id) {
                $datos['id'] = $id;                    // el id lo manda la URL, no el cuerpo
                $libros[$i] = Libro::fromArray($datos);
                $this->saveAll($libros);
                return $libros[$i];
            }
        }
        return null;
    }

    // ELIMINAR → true si lo ha borrado, false si no existía
    public function delete(int $id): bool
    {
        $libros = $this->findAll();
        $restantes = array_filter($libros, fn(Libro $l) => $l->getId() !== $id);
        if (count($restantes) === count($libros)) {
            return false;                              // no se ha quitado ninguno → no existía
        }
        $this->saveAll($restantes);
        return true;
    }

    // Reescribe el fichero completo: cabecera + una fila por libro
    private function saveAll(array $libros): void
    {
        $h = fopen($this->fichero, 'w');               // 'w' vacía el fichero antes de escribir
        flock($h, LOCK_EX);                            // bloqueo: evita dos escrituras a la vez
        fputcsv($h, self::CABECERA);
        foreach ($libros as $libro) {
            fputcsv($h, $libro->toCsvRow());
        }
        flock($h, LOCK_UN);
        fclose($h);
    }
}
