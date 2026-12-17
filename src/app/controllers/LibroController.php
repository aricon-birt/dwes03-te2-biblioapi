<?php
// Esqueleto provisional para probar el Router. En el paso 3 se sustituye por el real.
class LibroController
{
    public function index(): void
    {
        ApiResponse::success(200, 'index (pendiente)');
    }

    public function show(string $id): void
    {
        ApiResponse::success(200, "show $id (pendiente)");
    }

    public function store(): void
    {
        ApiResponse::success(201, 'store (pendiente)');
    }

    public function update(string $id): void
    {
        ApiResponse::success(200, "update $id (pendiente)");
    }

    public function destroy(string $id): void
    {
        ApiResponse::success(204, 'borrado');
    }
}
