<?php
// CONTROLADOR: recibe la operación que ha elegido el Router, valida la entrada,
// pide/guarda los datos a través del DataHandler y decide la respuesta y el código HTTP.
class LibroController
{
    // Campos que el cliente debe enviar en POST y PUT (el id nunca: lo pone el servidor)
    private const CAMPOS_OBLIGATORIOS = ['titulo', 'autor', 'isbn', 'genero', 'anio', 'disponible'];

    private CsvDataHandler $datos;

    public function __construct()
    {
        // Ruta al CSV relativa a ESTE fichero: src/app/controllers → ../../data → src/data/libros.csv
        $this->datos = new CsvDataHandler(__DIR__ . '/../../data/libros.csv');
    }

    // GET /libros → 200 + lista de libros
    public function index(): void
    {
        $libros = $this->datos->findAll();
        ApiResponse::success(200, 'Libros obtenidos correctamente', $libros);
    }

    // GET /libros/{id} → 200 + el libro | 400 id inválido | 404 no existe
    public function show(string $id): void
    {
        $id = $this->validarId($id);
        if ($id === null) {
            return;
        }
        $libro = $this->datos->findById($id);
        if ($libro === null) {
            ApiResponse::error(404, "No se ha encontrado el libro con id $id");
            return;
        }
        ApiResponse::success(200, 'Libro obtenido correctamente', $libro);
    }

    // POST /libros → 201 + el libro creado | 400 cuerpo no válido
    public function store(): void
    {
        $datos = $this->leerCuerpo();
        if ($datos === null) {
            return;
        }
        $libro = $this->datos->create($datos);
        ApiResponse::success(201, 'Libro creado correctamente', $libro);
    }

    // PUT /libros/{id} → 200 + el libro actualizado | 400 | 404
    public function update(string $id): void
    {
        $id = $this->validarId($id);
        if ($id === null) {
            return;
        }
        $datos = $this->leerCuerpo();
        if ($datos === null) {
            return;
        }
        $libro = $this->datos->update($id, $datos);
        if ($libro === null) {
            ApiResponse::error(404, "No se ha encontrado el libro con id $id");
            return;
        }
        ApiResponse::success(200, 'Libro actualizado correctamente', $libro);
    }

    // DELETE /libros/{id} → 204 sin cuerpo | 400 | 404
    public function destroy(string $id): void
    {
        $id = $this->validarId($id);
        if ($id === null) {
            return;
        }
        if (!$this->datos->delete($id)) {
            ApiResponse::error(404, "No se ha encontrado el libro con id $id");
            return;
        }
        ApiResponse::success(204, 'Libro eliminado correctamente');
    }

    // ---------- Métodos auxiliares (privados: solo los usa este controlador) ----------

    // El id llega de la URL como texto. Solo se aceptan enteros positivos ("3" sí; "abc", "-1", "0" no).
    // Devuelve el id como int, o null después de haber respondido 400.
    private function validarId(string $id): ?int
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            ApiResponse::error(400, "ID inválido: '$id'. Debe ser un número entero positivo");
            return null;
        }
        return (int) $id;
    }

    // Lee el cuerpo JSON de la petición (POST/PUT) y comprueba que estén todos los campos.
    // Devuelve el array de datos, o null después de haber respondido 400.
    private function leerCuerpo(): ?array
    {
        $json  = file_get_contents('php://input');   // el cuerpo "en crudo" de la petición
        $datos = json_decode($json, true);           // true → array asociativo, no objeto

        if (!is_array($datos)) {
            ApiResponse::error(400, 'El cuerpo de la petición debe ser un JSON válido');
            return null;
        }
        $faltan = array_diff(self::CAMPOS_OBLIGATORIOS, array_keys($datos));
        if ($faltan) {
            ApiResponse::error(400, 'Faltan campos obligatorios: ' . implode(', ', $faltan));
            return null;
        }
        return $datos;
    }
}
