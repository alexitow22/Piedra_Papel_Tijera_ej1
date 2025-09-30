<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="font-size: 4em; text-align: center; margin-top: 100px;" >
    <?php

    
    define ('PIEDRA1',  "&#x1F91C;");
    define ('PIEDRA2',  "&#x1F91B;");
    define ('TIJERAS',  "&#x1F596;");
    define ('PAPEL',    "&#x1F91A;" );

    $opciones = ['piedra','papel','tijeras'];

    $jugador1 = $opciones[rand(0,2)];
    $jugador2 = $opciones[rand(0,2)];

    function obtenerGrafico( int $jugador, string $opcion) {
        switch($opcion){
            case 'piedra':
                if($jugador === 1){
                    return PIEDRA1;
                }else{
                    return PIEDRA2;
                }
                break;
            case 'tijeras':
                return TIJERAS;
                break;
            case 'papel':
                return PAPEL;
                break;
            default:
                return "";
            
        }
    }

    function determinarGanador($j1, $j2) {
        if ($j1 === $j2) {
            return "Empate";
        }

        if (
            ($j1 === 'piedra' && $j2 === 'tijeras') ||
            ($j1 === 'tijeras' && $j2 === 'papel') ||
            ($j1 === 'papel' && $j2 === 'piedra')
        ) {
            return "Gana Jugador 1";
        } else {
            return "Gana Jugador 2";
        }
    }


    $grafico1 = obtenerGrafico(1, $jugador1);
    $grafico2 = obtenerGrafico(2, $jugador2);


    $resultado = determinarGanador($jugador1, $jugador2);
  
    ?>


    <p>Jugador 1  &nbsp;   Jugador 2</p>
    <p><?= $grafico1?> &nbsp; &nbsp; &nbsp; &nbsp;  <?= $grafico2?></p>
    <h2><?=$resultado?></h2>
    
            

</body>
</html>