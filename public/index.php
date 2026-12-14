<?php

require_once __DIR__ . '/../src/respostas.php';

try {
    $caminho = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    );

    $resposta = escolherResposta($caminho ?: '/');

    http_response_code($resposta['status']);
    header('Content-Type: ' . $resposta['content_type']);
    echo $resposta['body'];

} catch (Throwable $erro) {
    error_log((string) $erro);
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<h1>Erro</h1>';
}
