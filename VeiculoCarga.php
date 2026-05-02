<?php

declare(strict_types=1);

class VeiculoCarga extends Veiculo{

    protected float $capacidadeCarga;
    protected float $altura;
    protected float $largura;
    protected float $profundidade;

    public function __construct(float $capacidadeCarga, float $altura, float $largura, float $profundidade, string $placa, string $marca, string $modelo, 
                                int $anoModelo, int $anoFabricacao, string $chassi, string $renavam, string $procedencia, string $corExterna, string $corInterna, 
                                string $combustivel, string $motor, float $quilometragem, float $consumoMedio)
    {
        parent::__construct($placa, $marca, $modelo, $anoModelo,  $anoFabricacao,  $chassi,  $renavam, $procedencia,
                            $corExterna,  $corInterna,  $combustivel,  $motor,  $quilometragem,  $consumoMedio);
        $this->capacidadeCarga = $capacidadeCarga;
        $this->altura = $altura;
        $this->largura = $largura;
        $this->profundidade = $profundidade;
    }

    public function getCapacidadeCarga(): float
    {
        return $this->capacidadeCarga;
    }

    public function setCapacidadeCarga(float $capacidadeCarga): void
    {
        $this->capacidadeCarga = $capacidadeCarga;
    }

    public function getAltura(): float
    {
        return $this->altura;
    }

    public function setAltura(float $altura): void
    {
        $this->altura = $altura;
    }

    public function getLargura(): float
    {
        return $this->largura;
    }

    public function setLargura(float $largura): void
    {
        $this->largura = $largura;
    }

        public function getProfundidade(): float
    {
        return $this->profundidade;
    }

    public function setProfundidade(float $profundidade): void
    {
        $this->profundidade = $profundidade;
    }
}