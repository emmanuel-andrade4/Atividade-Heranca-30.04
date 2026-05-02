<?php

declare(strict_types=1);

class VeiculoPassageiro extends Veiculo{

    protected int $numeroPortas;
    protected int $numeroPassageiros;

    public function __construct(int $numeroPortas, int $numeroPassageiros, string $placa, string $marca, string $modelo, 
                                int $anoModelo, int $anoFabricacao, string $chassi, string $renavam, string $procedencia, string $corExterna, string $corInterna, 
                                string $combustivel, string $motor, float $quilometragem, float $consumoMedio)
    {
        parent::__construct($placa, $marca, $modelo, $anoModelo,  $anoFabricacao,  $chassi,  $renavam, $procedencia,
                            $corExterna,  $corInterna,  $combustivel,  $motor,  $quilometragem,  $consumoMedio);
        $this->numeroPortas = $numeroPortas;
        $this->numeroPassageiros = $numeroPassageiros;
    }

    public function getNumeroPortas(): int
    {
        return $this->numeroPortas;
    }

    public function setNumeroPortas(int $numeroPortas): void
    {
        $this->numeroPortas = $numeroPortas;
    }

    public function getNumeroPassageiros(): int
    {
        return $this->numeroPassageiros;
    }

    public function setNumeroPassageiros(int $numeroPassageiros): void
    {
        $this->numeroPassageiros = $numeroPassageiros;
    }
}