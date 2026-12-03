<?php

// Substitua pelo link direto do arquivo .txt ou caminho local
$url = "https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com"; 
$texto = file_get_contents($url);

if ($texto === false) {
    die("Erro ao carregar o arquivo. Verifique a URL ou o caminho.");
}

$bytes = strlen($texto);
$caracteres = mb_strlen($texto, "UTF-8");
echo "6. Tamanho: $bytes bytes | $caracteres caracteres.\n";

$linhas = substr_count($texto, "\n") + 1;
echo "8. Quantidade de linhas: $linhas\n";

$qtdAlice = substr_count($texto, "Alice");
echo "9. \"Alice\" aparece $qtdAlice vezes.\n";

$aliceMinusculaOriginal = substr_count($texto, "alice");
$textoMinusculo = mb_strtolower($texto, "UTF-8");
$aliceMinusculaConvertido = substr_count($textoMinusculo, "alice");

echo "10a. 'alice' no texto original: $aliceMinusculaOriginal vezes.\n";
echo "10b. 'alice' no texto em minúsculas: $aliceMinusculaConvertido vezes.\n\n";


preg_match_all('/\b\w+mente\b/u', $textoMinusculo, $matchesMente);

$qtdMenteSubstr = substr_count($textoMinusculo, "mente");
echo "11. Ocorrências de 'mente' (substr_count): $qtdMenteSubstr\n";

$palavrasTeste = ["rei", "gato", "a"];
echo "12. Comparação de métodos:\n";

foreach ($palavrasTeste as $palavra) {
    $contagemSubstr = substr_count($textoMinusculo, $palavra);
    
    $padrao = '/\b' . preg_quote($palavra, '/') . '\b/u';
    $contagemRegex = preg_match_all($padrao, $textoMinusculo);
    
    echo "   - Palavra '$palavra': substr_count = $contagemSubstr | regex = $contagemRegex\n";
}
echo "\n";

$personagens = [
    "Chapeleiro", "Coelho", "Gato", "Lagarta", 
    "Duquesa", "Lebre", "Grifo", "Tartaruga"
];

$contagemPersonagens = [];
foreach ($personagens as $personagem) {

    $busca = mb_strtolower($personagem, "UTF-8");
    $contagemPersonagens[$personagem] = substr_count($textoMinusculo, $busca);
}

arsort($contagemPersonagens);

echo "13. Ranking de Personagens:\n";
echo str_pad("PERSONAGEM", 15, " ") . " | " . str_pad("CITAÇÕES", 10, " ", STR_PAD_LEFT) . "\n";
echo str_repeat("-", 28) . "\n";

foreach ($contagemPersonagens as $nome => $total) {
    $nomeFormatado = str_pad($nome, 15, " ", STR_PAD_RIGHT);
    $numeroFormatado = str_pad(number_format($total, 0, ',', '.'), 10, " ", STR_PAD_LEFT);
    echo "$nomeFormatado | $numeroFormatado\n";
}
echo "\n";

preg_match_all('/\b[\p{L}]+\b/u', $texto, $todasPalavras);
$maiorPalavra = "";
$tamanhoMaior = 0;

foreach ($todasPalavras[0] as $palavra) {
    $tamanhoAtual = mb_strlen($palavra, "UTF-8");
    if ($tamanhoAtual > $tamanhoMaior) {
        $tamanhoMaior = $tamanhoAtual;
        $maiorPalavra = $palavra;
    }
}
echo "14. Maior palavra: '$maiorPalavra' ($tamanhoMaior letras).\n";

$exclamacoes = substr_count($texto, "!");
$interrogacoes = substr_count($texto, "?");

echo "15. Pontuação: $exclamacoes exclamações (!) vs $interrogacoes interrogações (?).\n";
if ($exclamacoes > $interrogacoes) {
    echo "    Conclusão: O livro é mais EXCLAMATIVO.\n";
} elseif ($interrogacoes > $exclamacoes) {
    echo "    Conclusão: O livro é mais INTERROGATIVO.\n";
} else {
    echo "    Conclusão: Há um empate exato.\n";
}
