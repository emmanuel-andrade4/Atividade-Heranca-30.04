<?php

declare(strict_types=1);

require_once 'Veiculo.php';
require_once 'VeiculoCarga.php';
require_once 'VeiculoPassageiro.php';

$carga = new VeiculoCarga(
    1000.00, 3.0, 2.0, 3.0,
    'BYE4F45', 'Mercedes', 'Accelo 815', 2012, 2012, '5pcTKBKXHf2CD8921','77441180440', 
    'Nacional', 'Prata', 'Caramelo', 'Diesel', 'MB OM 924 LA', 10000.00, 5.5
);

$passageiro = new VeiculoPassageiro(
    4, 5,
    'CID4F14', 'Mitsubishi', 'Lancer Evolution IX', 2005, 2007, '65xyDBm4CEuNk2360', 
    '31760573166', 'Importado', 'Preto', 'Caramelo', 'Gasolina', '4G63T', 5000.00, 6.5
);

echo "= RELÁTORIO SOBRE O VEÍCULO DE CARGA =" . PHP_EOL;
echo "Placa: " . $carga->getPlaca() . PHP_EOL;
echo "Marca: " . $carga->getMarca() . PHP_EOL;
echo "Modelo: " . $carga->getModelo() . PHP_EOL;
echo "Ano do Modelo: " . $carga->getAnoModelo() . PHP_EOL;
echo "Ano de Fabricação: " . $carga->getAnoFabricacao() . PHP_EOL;
echo "Chassi: " . $carga->getChassi() . PHP_EOL;
echo "Renavam: " . $carga->getRenavam() . PHP_EOL;
echo "Procedência: " . $carga->getProcedencia() . PHP_EOL;
echo "Cor Externa: " . $carga->getCorExterna() . PHP_EOL;
echo "Cor Interna: " . $carga->getCorInterna() . PHP_EOL;
echo "Combustível: " . $carga->getCombustivel() . PHP_EOL;
echo "Motor: " . $carga->getMotor() . PHP_EOL;
echo "Quilometragem: " . $carga->getQuilometragem() . PHP_EOL;
echo "Consumo Médio: " . $carga->getConsumoMedio() . PHP_EOL;
echo "Capacidade de Carga: " . $carga->getCapacidadeCarga() . PHP_EOL;
echo "Altura: " . $carga->getAltura() . PHP_EOL;
echo "Largura: " . $carga->getLargura() . PHP_EOL;
echo "Profundidade: " . $carga->getProfundidade() . PHP_EOL . PHP_EOL;

echo "= RELÁTORIO SOBRE O VEÍCULO DE PASSAGEIROS =" . PHP_EOL;
echo "Placa: " . $passageiro->getPlaca() . PHP_EOL;
echo "Marca: " . $passageiro->getMarca() . PHP_EOL;
echo "Modelo: " . $passageiro->getModelo() . PHP_EOL;
echo "Ano do Modelo: " . $passageiro->getAnoModelo() . PHP_EOL;
echo "Ano de Fabricação: " . $passageiro->getAnoFabricacao() . PHP_EOL;
echo "Chassi: " . $passageiro->getChassi() . PHP_EOL;
echo "Renavam: " . $passageiro->getRenavam() . PHP_EOL;
echo "Procedência: " . $passageiro->getProcedencia() . PHP_EOL;
echo "Cor Externa: " . $passageiro->getCorExterna() . PHP_EOL;
echo "Cor Interna: " . $passageiro->getCorInterna() . PHP_EOL;
echo "Combustível: " . $passageiro->getCombustivel() . PHP_EOL;
echo "Motor: " . $passageiro->getMotor() . PHP_EOL;
echo "Quilometragem: " . $passageiro->getQuilometragem() . PHP_EOL;
echo "Consumo Médio: " . $passageiro->getConsumoMedio() . PHP_EOL;
echo "Número de Portas: " . $passageiro->getNumeroPortas() . PHP_EOL;
echo "Número de Passageiros: " . $passageiro->getNumeroPassageiros() . PHP_EOL;