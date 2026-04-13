<?php

class Coche {
    private string $marca;
    private string $modelo;
    private int $velocidadActual;
    private bool $estaEncendido;

    public function __construct(string $marca, string $modelo) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->velocidadActual = 0;
        $this->estaEncendido = false;
    }

    public function encender(): void {
        $this->estaEncendido = true;
        echo "El coche ha sido encendido.\n";
    }

    public function apagar(): void {
        $this->estaEncendido = false;
        $this->velocidadActual = 0;
        echo "Coche apagado y detenido.\n";
    }

    public function acelerar(int $incremento): void {
        if (!$this->estaEncendido) {
            echo "Error: No puedes acelerar, el coche está apagado.\n";
            return;
        }

        if ($incremento > 0) {
            $this->velocidadActual += $incremento;
            echo "Acelerando... Velocidad actual: {$this->velocidadActual} km/h.\n";
        }
    }

    public function frenar(int $decremento): void {
        if ($decremento > 0) {
            $this->velocidadActual -= $decremento;
            
            if ($this->velocidadActual < 0) {
                $this->velocidadActual = 0;
            }
            echo "Frenando... Velocidad actual: {$this->velocidadActual} km/h.\n";
        }
    }

    public function getEstado(): string {
        $status = $this->estaEncendido ? "Encendido" : "Apagado";
        return "Vehículo: {$this->marca} {$this->modelo} | Estado: {$status} | Velocidad: {$this->velocidadActual} km/h";
    }
}

function menu($coche) {
    echo "\n" . $coche->getEstado() . "\n";
    echo "1. Encender\n2. Acelerar\n3. Frenar\n4. Apagar\n5. Salir\nSeleccione: ";
    return trim(fgets(STDIN));
}

$miCoche = new Coche("Toyota", "Corolla");

do {
    $opcion = menu($miCoche);

    switch ($opcion) {
        case '1':
            $miCoche->encender();
            break;
        case '2':
            echo "Kilómetros a aumentar: ";
            $v = (int)fgets(STDIN);
            $miCoche->acelerar($v);
            break;
        case '3':
            echo "Kilómetros a reducir: ";
            $v = (int)fgets(STDIN);
            $miCoche->frenar($v);
            break;
        case '4':
            $miCoche->apagar();
            break;
        case '5':
            echo "Saliendo del simulador...\n";
            break;
        default:
            echo "Opción no válida.\n";
    }
} while ($opcion !== '5');