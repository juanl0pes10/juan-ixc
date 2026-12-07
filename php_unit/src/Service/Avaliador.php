<?php

namespace Alura\Leilao\Service;
class Avaliador
{
    private $maiorValor;

    public function avalia(\Alura\Leilao\Model\Leilao $leilao): void
    {
        $lances = $leilao->getLances();
        $ultimoLance = $lances[count($lances) - 1];;
        $this->maiorValor = $ultimoLance->getValor();
    }

    public function getMaiorValor(): float
    {
        return $this->maiorValor;
    }
}