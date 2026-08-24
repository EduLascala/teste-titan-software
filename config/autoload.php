<?php

spl_autoload_register(function ($class) {
    // Array mapeando o namespace para o diretório físico
    $prefixes = [
        'App\\'    => __DIR__ . '/../app/',
        'Config\\' => __DIR__ . '/../config/'
    ];
    
    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        
        // Se a classe atual não usa este prefixo, pula para o próximo
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        
        // Pega o nome relativo da classe
        $relative_class = substr($class, $len);
        
        // Constrói o caminho completo do arquivo
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        // Se o arquivo existir, faz o require e encerra a função
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});