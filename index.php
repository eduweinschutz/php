<?php

/**
 * Mapeador de Pastas do Computador
 * Lista a estrutura de diretórios de forma recursiva
 */

function mapearPastas(string $caminho, int $profundidade = 0, int $maxProfundidade = 3): void
{
    if ($profundidade > $maxProfundidade) {
        return;
    }

    $itens = @scandir($caminho);
    if ($itens === false) {
        return;
    }

    $pastas = [];
    $arquivos = [];

    foreach ($itens as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $caminhoCompleto = $caminho . DIRECTORY_SEPARATOR . $item;

        if (is_dir($caminhoCompleto)) {
            $pastas[] = $item;
        } else {
            $arquivos[] = $item;
        }
    }

    sort($pastas);
    sort($arquivos);

    $indentacao = str_repeat('│   ', $profundidade);

    foreach ($pastas as $pasta) {
        echo $indentacao . '├── 📁 ' . $pasta . PHP_EOL;
        mapearPastas($caminho . DIRECTORY_SEPARATOR . $pasta, $profundidade + 1, $maxProfundidade);
    }

    foreach ($arquivos as $arquivo) {
        echo $indentacao . '├── 📄 ' . $arquivo . PHP_EOL;
    }
}

// Diretório a ser mapeado (padrão: diretório home do usuário)
$diretorioBase = $argv[1] ?? getenv('HOME') ?: '.';
$profundidadeMax = isset($argv[2]) ? (int) $argv[2] : 2;

echo "=== Mapeamento de Pastas ===" . PHP_EOL;
echo "Diretório: " . realpath($diretorioBase) . PHP_EOL;
echo "Profundidade máxima: " . $profundidadeMax . PHP_EOL;
echo str_repeat('=', 40) . PHP_EOL . PHP_EOL;

echo '📁 ' . basename(realpath($diretorioBase)) . PHP_EOL;
mapearPastas($diretorioBase, 0, $profundidadeMax);

echo PHP_EOL . "=== Fim do Mapeamento ===" . PHP_EOL;

?>
