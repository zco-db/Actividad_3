<?php

class Producto {
    private string $nombre;
    private float $precio;
    private int $stock;

    public function __construct(string $nombre, float $precio, int $stockInicial) {
        $this->nombre = $nombre;
        $this->precio = ($precio > 0) ? $precio : 0.0;
        $this->stock = ($stockInicial > 0) ? $stockInicial : 0;
    }

    public function vender(int $cantidad): bool {
        if ($cantidad <= 0) {
            echo "Error: La cantidad a vender debe ser mayor a cero.\n";
            return false;
        }

        if ($this->stock >= $cantidad) {
            $this->stock -= $cantidad;
            echo "Venta realizada: {$cantidad} unidad(es) de '{$this->nombre}'.\n";
            return true;
        }

        echo "Error: Stock insuficiente para vender {$cantidad} unidades de '{$this->nombre}'.\n";
        return false;
    }

    public function reponer(int $cantidad): void {
        if ($cantidad > 0) {
            $this->stock += $cantidad;
            echo "Stock repuesto: {$cantidad} unidades.\n";
        } else {
            echo "Error: valor no permitido.\n";
        }
    }

    public function obtenerInfo(): string {
        return sprintf(
            "Producto: %-15s | Precio: $%7.2f | Stock: %d unidades",
            $this->nombre,
            $this->precio,
            $this->stock
        );
    }
}


function capturarDato($mensaje) {
    echo $mensaje;
    return trim(fgets(STDIN));
}

$nom = capturarDato("Nombre del producto: ");
$pre = (float)capturarDato("Precio unitario: ");
$stk = (int)capturarDato("Stock inicial: ");

$item = new Producto($nom, $pre, $stk);

do {
    echo "\n--- GESTIÓN DE PRODUCTO ---\n";
    echo "1. Ver información técnica\n2. Registrar Venta\n3. Reponer Mercancía\n4. Salir\nOpción: ";
    
    $opcion = capturarDato("");

    switch ($opcion) {
        case '1':
            echo "\n" . $item->obtenerInfo() . "\n";
            break;

        case '2':
            $cant = (int)capturarDato("Cantidad a vender: ");
            $item->vender($cant);
            break;

        case '3':
            $cant = (int)capturarDato("Cantidad a ingresar: ");
            $item->reponer($cant);
            break;

        case '4':
            echo "Cerrando módulo de inventario...\n";
            break;

        default:
            echo "Opción no válida.\n";
            break;
    }
} while ($opcion !== '4');