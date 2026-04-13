<?php

class Libro {
    private string $titulo;
    private string $autor;
    private int $paginas;

    public function __construct(string $titulo, string $autor, int $paginas) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->paginas = ($paginas > 0) ? $paginas : 0;
    }

    public function mostrarInfo(): void {
        echo "El libro '{$this->titulo}' por '{$this->autor}' tiene {$this->paginas} páginas.\n";
    }

    public function esLargo(): bool {
        return $this->paginas > 500;
    }

    public function getTitulo(): string { return $this->titulo; }
    public function getAutor(): string { return $this->autor; }
}

function solicitarTexto($mensaje): string {
    echo $mensaje;
    return trim(fgets(STDIN));
}

echo "--- REGISTRO DE BIBLIOTECA ---\n";

$tit = solicitarTexto("Título del libro: ");
$aut = solicitarTexto("Autor del libro: ");
$pag = (int)solicitarTexto("Cantidad de páginas: ");

$nuevoLibro = new Libro($tit, $aut, $pag);

echo "\n--- INFORMACIÓN DEL LIBRO ---\n";
$nuevoLibro->mostrarInfo();

if ($nuevoLibro->esLargo()) {
    echo "Estado: Es un libro largo.\n";
} else {
    echo "Estado: Es un libro corto.\n";
}