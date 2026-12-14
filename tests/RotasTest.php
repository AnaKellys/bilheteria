<?php

require_once __DIR__ . '/../src/respostas.php';

use PHPUnit\Framework\TestCase;

class RotasTest extends TestCase
{
    public function testRotaInicial(): void
    {
        $resposta = escolherResposta('/');

        self::assertSame(200, $resposta['status']);
    }

    public function testRotaSaude(): void
    {
        $resposta = escolherResposta('/saude');

        self::assertSame(200, $resposta['status']);
    }

    public function testCaminhoInexistente(): void
    {
        $resposta = escolherResposta('/pagina-inexistente');

        self::assertSame(404, $resposta['status']);
    }
}
