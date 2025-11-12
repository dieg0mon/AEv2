<?php
// ===============================
//  PROYECTO: LAS CABRAS DE SATURNO
// ===============================
//
// Contexto: La colonia Capra Majoris, en los anillos de Saturno,
// ha sido impactada por bolas de queso ardiente procedentes del
// cinturón de Meteorquesos. Este programa ayudará a los técnicos
// a analizar los daños y calcular las pérdidas (y ganancias).
//
// Simbología del mapa ($capraMajoris):
// "0" -> terreno rocoso
// "~" -> atmósfera de metano
// "C" -> zona habitada (corrales de cabras)
//
// Los impactos se almacenan en el array $impacts
// como coordenadas [fila, columna].
//
// =========================================
// MAPA ORIGINAL DE CAPRA MAJORIS
// =========================================

$capraMajoris = [
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', 'C', 'C', 'C', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '0', '0', '0', 'C', '0', 'C', 'C', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', 'C', 'C', '0', '0', 'C', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '0', 'C', 'C', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~']
];

// Coordenadas [fila, columna] de los impactos de queso
$impacts = [
    [20, 4],
    [2, 13],
    [13, 12],
    [3, 17],
    [2, 13],
    [5, 19],
    [6, 18],
    [5, 2],
    [20, 13],
    [9, 7],
    [5, 9],
    [15, 16],
    [16, 13],
    [16, 9],
    [16, 0],
    [3, 19],
    [19, 8],
    [1, 16],
    [18, 4],
    [21, 23],
    [7, 17],
    [22, 15],
    [21, 6],
    [14, 8],
    [12, 23],
    [7, 7],
    [22, 4],
    [3, 21],
    [2, 3],
    [8, 11],
    [0, 4],
    [7, 21],
    [11, 4],
    [7, 15],
    [6, 17],
    [5, 19],
    [4, 19],
    [4, 7],
    [23, 21],
    [15, 20],
    [2, 9],
    [21, 2],
    [1, 13],
    [7, 10],
    [21, 5],
    [13, 17],
    [2, 14],
    [11, 14],
    [22, 17],
    [18, 22],
    [2, 23],
    [3, 1],
    [18, 6],
    [17, 12],
    [18, 18],
    [20, 2],
    [3, 14],
    [11, 21],
    [6, 5],
    [6, 2],
    [12, 23],
    [18, 18],
    [21, 6],
    [10, 12],
    [5, 4],
    [16, 19],
    [8, 10],
    [12, 21],
    [15, 1],
    [20, 14],
    [3, 20],
    [6, 19],
    [20, 13],
    [15, 4],
    [10, 2],
    [5, 16],
    [20, 1],
    [12, 13],
    [11, 5],
    [12, 14],
    [8, 3],
    [6, 8],
    [19, 7],
    [16, 9],
    [13, 20],
    [3, 5],
    [1, 0],
    [20, 14],
    [12, 21],
    [12, 16],
    [15, 7],
    [9, 1],
    [1, 18],
    [20, 6],
    [8, 6],
    [22, 1],
    [10, 22],
    [19, 19],
    [7, 16],
    [8, 8]
];


// =========================================
// ESCRIBE AQUÍ LA DEFINICIÓN DE LAS FUNCIONES
// =========================================

function showMap($capraMajoris){
    for ($i=0; $i < count($capraMajoris); $i++) { 
        echo "<br>";

        for ($j=0; $j < count($capraMajoris[$i]); $j++) { 
            echo $capraMajoris[$i][$j];
        }

    }
}

function showMapAfected($capraMajoris, $impacts){
    $letra = "Q";
    $fila = [];
    $columna = [];

    for ($i=0; $i < count($impacts); $i++) { 
        $fila = $impacts[$i][0];
        $columna = $impacts[$i][1];

        if ($capraMajoris[$fila][$columna] == "C") {
            $capraMajoris[$fila][$columna] = $letra;
        }   

    }
    showMap($capraMajoris);
    return $capraMajoris;
}

function cabraMalOliente($capraMajoris){
    $cabrasAfectadas = 0;
    $ml = 0;
    $cabrasPorKm = 3000;
    $mlPorCabra = 10;

    for ($i=0; $i < count($capraMajoris); $i++) { 
        for ($j=0; $j < count($capraMajoris[$i]); $j++) { 

            if ($capraMajoris[$i][$j] == "Q") {
                $cabrasAfectadas += $cabrasPorKm;
                
            }
        }
    }
    $ml = $cabrasAfectadas * $mlPorCabra;
    $litrosNecesarios = $ml / 1000;

    echo "<br>El total de cabras afectadas son de: $cabrasAfectadas y se necesitaran $litrosNecesarios Litros para desinfectarlas<br>";
}

function showMapDamage($capraMajoris, $impacts){
    $letraX = "X";
    $letraS = "S";
    $fila = [];
    $columna = [];

    
    for ($i=0; $i < count($impacts); $i++) { 
        $fila = $impacts[$i][0];
        $columna = $impacts[$i][1];

        if ($capraMajoris[$fila][$columna] == "0") {
            $capraMajoris[$fila][$columna] = $letraX;
        }  

        if ($capraMajoris[$fila][$columna] == "~") {
            $capraMajoris[$fila][$columna] = $letraS;
        }  

    }
    showMap($capraMajoris);

    return $capraMajoris;
}

function damageCosts($capraMajoris){
    $costeRocoso = 75000;
    $totalRocoso = 0;
    $costeHabitado = 250000;
    $totalHabitado = 0;

    for ($i=0; $i < count($capraMajoris); $i++) {
        for ($j=0; $j < count($capraMajoris[$i]); $j++) { 

            if ($capraMajoris[$i][$j] == "X") {
                $totalRocoso += $costeRocoso;
            }
            if ($capraMajoris[$i][$j] == "Q") {
                $totalHabitado += $costeHabitado;
            }
        }
    }

    $costeTotal = $totalHabitado + $totalRocoso;

    return $costeTotal;
}

function atmosferaGaseosa($capraMajoris){
    $cuentaAtmosfera = 0;

    for ($i=0; $i < count($capraMajoris); $i++) { 
        for ($j=0; $j < count($capraMajoris[$i]); $j++) { 

            if ($capraMajoris[$i][$j] == "~") {
                $cuentaAtmosfera ++;
            }

        }
    }
    
    return $cuentaAtmosfera;
}

function atmosferaAfectada($capraMajoris){
    $cuentaAtmosferaAfectada = 0;

    for ($i=0; $i < count($capraMajoris); $i++) { 
        for ($j=0; $j < count($capraMajoris[$i]); $j++) { 

            if ($capraMajoris[$i][$j] == "S") {
                $cuentaAtmosferaAfectada ++;
            }

        }
    }
    
    return $cuentaAtmosferaAfectada;
}

function recaudacionPeces($capraMajoris){
    $costeTotal = damageCosts($capraMajoris);
    $cuentaAtmosferaAfectada = atmosferaAfectada($capraMajoris);
    $cuentaAtmosfera = atmosferaGaseosa($capraMajoris);
    
    
    $toneladas = 1000;
    $precioKg = 7;

    $toneladasPorCasilla = $toneladas / $cuentaAtmosfera;
    
    $pecesImpactos = $toneladasPorCasilla * $cuentaAtmosferaAfectada;

    $totalRecaudado = round($pecesImpactos * 1000 * $precioKg);

   

    $costeNeto = $costeTotal - $totalRecaudado;
    

    echo "<br>El coste total de la limpieza es de: $costeTotal<br> 
    El total de la recaudacion de la ONG seran: $totalRecaudado<br>
    Los daños netos seran de $costeNeto";

}

// =========================================
// ESCRIBE AQUÍ TU PROGRAMA PRINCIPAL
// =========================================

echo "👺Mapa Principal: <br>";
showMap($capraMajoris);

echo "<br>🥵Mapa con Impactos: ";
$capraMajoris = showMapAfected($capraMajoris, $impacts);

echo "<br>🤢Cabras afectadas y Litros Necesarios:<br> ";
cabraMalOliente($capraMajoris);

echo "<br>🎇Mapa con todos los impactos: <br> ";
$capraMajoris = showMapDamage($capraMajoris, $impacts);

echo "<br>☣Total recaudacion de peces gaseosos: <br> ";
recaudacionPeces($capraMajoris);

?>