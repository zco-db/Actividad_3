<?php

class Estudiante {
    private string $nombre;
    private int $edad;
    private array $calificaciones;

    public function __construct(string $nombre, int $edad) {
        $this->nombre = $nombre;
        $this->edad = ($edad > 0) ? $edad : 0;
        $this->calificaciones = [];
    }

    public function agregarCalificacion(float $nota): void {
        if ($nota >= 0 && $nota <= 20) { // Asumiendo escala de 0 a 20
            $this->calificaciones[] = $nota;
            echo "Nota {$nota} agregada correctamente.\n";
        } else {
            echo "Error: La nota {$nota} no es válida.\n";
        }
    }

    public function calcularPromedio(): float {
        $cantidad = count($this->calificaciones);
        
        if ($cantidad === 0) {
            return 0.0;
        }

        $suma = array_sum($this->calificaciones);
        return $suma / $cantidad;
    }

    public function getNombre(): string { return $this->nombre; }
    public function getNotas(): array { return $this->calificaciones; }
}


function leerEntrada($mensaje) {
    echo $mensaje;
    return trim(fgets(STDIN));
}

$nom = leerEntrada("Nombre del estudiante: ");
$ed  = (int)leerEntrada("Edad: ");

$alumno = new Estudiante($nom, $ed);

do {
    echo "\n--- GESTIÓN DE NOTAS: {$alumno->getNombre()} ---";
    echo "\n1. Agregar Calificación";
    echo "\n2. Ver Promedio Actual";
    echo "\n3. Ver todas las notas";
    echo "\n4. Salir";
    echo "\nOpción: ";
    
    $opcion = leerEntrada("");

    switch ($opcion) {
        case '1':
            $nota = (float)leerEntrada("Ingrese la calificación: ");
            $alumno->agregarCalificacion($nota);
            break;

        case '2':
            $promedio = $alumno->calcularPromedio();
            echo "El promedio actual de {$alumno->getNombre()} es: " . number_format($promedio, 2) . "\n";
            break;

        case '3':
            $notas = $alumno->getNotas();
            if (empty($notas)) {
                echo "El estudiante aún no tiene calificaciones registradas.\n";
            } else {
                echo "Lista de notas: [" . implode(", ", $notas) . "]\n";
            }
            break;

        case '4':
            echo "Cerrando sistema de gestión escolar...\n";
            break;

        default:
            echo "Opción no reconocida.\n";
            break;
    }
} while ($opcion !== '4');