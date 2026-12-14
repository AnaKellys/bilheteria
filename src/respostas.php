<?php

function escolherResposta(string $caminho): array
{
    if ($caminho === '/') {
        return [
            'status' => 200,
            'body' => '<h1>Bilheteria teste</h1>',
            'content_type' => 'text/html; charset=UTF-8',
        ];
    }

    if ($caminho === '/saude') {
        return [
            'status' => 200,
            'body' => json_encode([
                'status' => 'ok',
            ], JSON_THROW_ON_ERROR),
            'content_type' => 'application/json; charset=UTF-8',
        ];
    }

    return [
        'status' => 404,
        'body' => '<h1>Não encontrada</h1>',
        'content_type' => 'text/html; charset=UTF-8',
    ];
}