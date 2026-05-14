<?php

$arquivo = $_FILES['arquivo'];

$tiposPermitidos = [
    "image/jpeg",
    "image/png"
];

$tamanhoMaximo = 2 * 1024 * 1024;

if(!in_array($arquivo['type'], $tiposPermitidos)){

    echo "Tipo inválido!";
    exit;
}

if($arquivo['size'] > $tamanhoMaximo){

    echo "Arquivo muito grande!";
    exit;
}

$pasta = "uploads/";

move_uploaded_file(
    $arquivo['tmp_name'],
    $pasta . $arquivo['name']
);

echo "Upload realizado com sucesso!";

?>