<?php

declare(strict_types=1);

abstract class Veiculo {

    protected string $placa;
    protected string $marca;
    protected string $modelo;
    protected int $anoModelo;
    protected int $anoFabricacao;
    protected string $chassi;
    protected string $renavam;
    protected string $procedencia;
    protected string $corExterna;
    protected string $corInterna;
    protected string $combustivel;
    protected string $motor;
    protected float $quilometragem;
    protected float $consumoMedio;

    public function __construct(string $placa, string $marca, string $modelo, int $anoModelo, int $anoFabricacao, string $chassi, string $renavam, string $procedencia,
                                string $corExterna, string $corInterna, string $combustivel, string $motor, float $quilometragem, float $consumoMedio)
    {
        $this->placa = $placa;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->anoModelo = $anoModelo;
        $this->anoFabricacao = $anoFabricacao;
        $this->chassi = $chassi;
        $this->renavam = $renavam;
        $this->procedencia = $procedencia;
        $this->corExterna = $corExterna;
        $this->corInterna = $corInterna;
        $this->combustivel = $combustivel;
        $this->motor = $motor;
        $this->quilometragem = $quilometragem;
        $this->consumoMedio = $consumoMedio;
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }
    public function setPlaca(string $placa): void
    {
        $this->placa = $placa;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }
    public function setMarca(string $marca): void
    {
        $this->marca = $marca;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }
    public function setModelo(string $modelo): void
    {
        $this->modelo = $modelo;
    }

    public function getAnoModelo(): int
    {
        return $this->anoModelo;
    }
    public function setAnoModelo(int $anoModelo): void
    {
        $this->anoModelo = $anoModelo;
    }

    public function getAnoFabricacao(): int
    {
        return $this->anoFabricacao;
    }
    public function setAnoFabricacao(int $anoFabricacao): void
    {
        $this->anoFabricacao = $anoFabricacao;
    }

    public function getChassi(): string
    {
        return $this->chassi;
    }
    public function setChassi(string $chassi): void
    {
        $this->chassi = $chassi;
    }

    public function getRenavam(): string
    {
        return $this->renavam;
    }
    public function setRenavam(string $renavam): void
    {
        $this->renavam = $renavam;
    }

    public function getProcedencia(): string
    {
        return $this->procedencia;
    }
    public function setProcedencia(string $procedencia): void
    {
        $this->procedencia = $procedencia;
    }

    public function getCorExterna(): string
    {
        return $this->corExterna;
    }
    public function setCorExterna(string $corExterna): void
    {
        $this->corExterna = $corExterna;
    }

    public function getCorInterna(): string
    {
        return $this->corInterna;
    }
    public function setCorInterna(string $corInterna): void
    {
        $this->corInterna = $corInterna;
    }

    public function getCombustivel(): string
    {
        return $this->combustivel;
    }
    public function setCombustivel(string $combustivel): void
    {
        $this->combustivel = $combustivel;
    }

    public function getMotor(): string
    {
        return $this->motor;
    }
    public function setMotor(string $motor): void
    {
        $this->motor = $motor;
    }

    public function getQuilometragem(): float
    {
        return $this->quilometragem;
    }
    public function setQuilometragem(float $quilometragem): void
    {
        $this->quilometragem = $quilometragem;
    }

    public function getConsumoMedio(): float
    {
        return $this->consumoMedio;
    }
    public function setConsumoMedio(float $consumoMedio): void
    {
        $this->consumoMedio = $consumoMedio;
    }
}