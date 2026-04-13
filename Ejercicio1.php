<?php

class CuentaBancaria {
    private string $titular;
    private float $saldo;

    public function __construct(string $titular, float $saldoInicial) {
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    public function getTitular(): string {
        return $this->titular;
    }

    public function getSaldo(): float {
        return $this->saldo;
    }

    public function procesarDeposito(float $monto): bool {
        if ($monto > 0) {
            $this->saldo += $monto;
            return true;
        }
        return false;
    }

    public function procesarRetiro(float $monto): int {
        if ($monto <= 0) return 0; 
        if ($monto > $this->saldo) return -1; 
        
        $this->saldo -= $monto;
        return 1; 
    }
}

function solicitarDato($mensaje) {
    echo $mensaje;
    return trim(fgets(STDIN));
}

$nombre = solicitarDato("Ingrese el nombre del titular: ") ?: "Usuario Anónimo";
$cuenta = new CuentaBancaria($nombre, 500.0);

do {
    echo "\n--- MENÚ BANCARIO: {$cuenta->getTitular()} ---";
    echo "\n1. Consultar Saldo\n2. Retirar\n3. Depositar\n4. Salir\nOpción: ";
    
    $opcion = solicitarDato("");

    switch ($opcion) {
        case '1':
            echo "Saldo actual: {$cuenta->getSaldo()}\n";
            break;
        case '2':
            $monto = (float)solicitarDato("Monto a retirar: ");
            $res = $cuenta->procesarRetiro($monto);
            if ($res === 1) echo "Retiro exitoso. Nuevo saldo: {$cuenta->getSaldo()}\n";
            elseif ($res === -1) echo "Error: Fondos insuficientes.\n";
            else echo "Error: Monto no válido.\n";
            break;
        case '3':
            $monto = (float)solicitarDato("Monto a depositar: ");
            if ($cuenta->procesarDeposito($monto)) {
                echo "Depósito exitoso. Nuevo saldo: {$cuenta->getSaldo()}\n";
            } else {
                echo "Error: El monto debe ser positivo.\n";
            }
            break;
        case '4':
            echo "Saliendo del sistema...\n";
            break;
        default:
            echo "Opción inválida.\n";
            break;
    }
} while ($opcion !== '4');