<?php

class Rectangulo {
    private float $ancho;
    private float $alto;

    public function __construct(float $ancho, float $alto) {
        $this->ancho = ($ancho > 0) ? $ancho : 0;
        $this->alto = ($alto > 0) ? $alto : 0;
    }

    /**
     * Calcula el área: ancho * alto
     */
    public function calcularArea(): float {
        return $this->ancho * $this->alto;
    }

    /**
     * Calcula el perímetro: 2 * (ancho + alto)
     */
    public function calcularPerimetro(): float {
        return 2 * ($this->ancho + $this->alto);
    }

    public function getAncho(): float { return $this->ancho; }
    public function getAlto(): float { return $this->alto; }
}

function solicitarFlotante($mensaje): float {
    echo $mensaje;
    return (float)trim(fgets(STDIN));
}

echo "--- CÁLCULO DE PROPIEDADES DEL RECTÁNGULO ---\n";

$anchoUser = solicitarFlotante("Ingrese el ancho: ");
$altoUser  = solicitarFlotante("Ingrese el alto: ");

$miRectangulo = new Rectangulo($anchoUser, $altoUser);

echo "\nResultados:";
echo "\n---------------------------";
echo "\nÁrea:      " . $miRectangulo->calcularArea();
echo "\nPerímetro: " . $miRectangulo->calcularPerimetro();
echo "\n---------------------------\n";