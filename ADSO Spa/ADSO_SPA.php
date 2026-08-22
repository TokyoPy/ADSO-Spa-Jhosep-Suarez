<?php

$catalogo = array(
    array('nombre' => 'Limpieza facial',            'precio' => 80000,  'duracion' => 2),
    array('nombre' => 'Manicure',                    'precio' => 35000,  'duracion' => 1),
    array('nombre' => 'Pedicure',                     'precio' => 40000,  'duracion' => 1),
    array('nombre' => 'Masaje relajante',             'precio' => 90000,  'duracion' => 1),
    array('nombre' => 'Masaje descontracturante',     'precio' => 100000, 'duracion' => 1),
    array('nombre' => 'Exfoliación corporal',         'precio' => 60000,  'duracion' => 1),
    array('nombre' => 'Tratamiento antiedad',         'precio' => 120000, 'duracion' => 2),
);


$empleados = array();



function registrarEmpleado(&$empleados) {


    $continuar = 's';

    while ($continuar == 's') {


        $nombre = '';
        while ($nombre == '') {
            echo "Nombre del empleado: ";
            $nombre = trim(fgets(STDIN)); 
                                        
            if ($nombre == '') {
                echo "El nombre no puede quedar vacío.\n";
            }
        }

        
        $especialidad = '';
        while ($especialidad == '') {
            echo "Especialidad: ";
            $especialidad = trim(fgets(STDIN));
            if ($especialidad == '') {
                echo "La especialidad no puede quedar vacía.\n";
            }
        }

        
        $nuevoEmpleado = array(
            'nombre'       => $nombre,
            'especialidad' => $especialidad,
            'citas'        => array() 
        );

        $empleados[] = $nuevoEmpleado; 

        echo "Empleado registrado con éxito.\n\n";

        echo "¿Desea registrar otro empleado? (s/n): ";
        $continuar = strtolower(trim(fgets(STDIN))); 
                                                        
    }
}



function registrarCita(&$empleados, $catalogo) {


    if (count($empleados) == 0) {
        echo "No hay empleados registrados. Registre uno primero.\n\n";
        return;
    }


    echo "Empleados disponibles:\n";
    for ($i = 0; $i < count($empleados); $i++) {
        $numero = $i + 1; // le sumamos 1 para que el usuario vea 1,2,3... en vez de 0,1,2...
        echo $numero . ". " . $empleados[$i]['nombre'] . " (" . $empleados[$i]['especialidad'] . ")\n";
    }


    $numEmpleado = 0;
    while ($numEmpleado < 1 || $numEmpleado > count($empleados)) {
        echo "Seleccione el número del empleado: ";
        $numEmpleado = (int) trim(fgets(STDIN)); 
        if ($numEmpleado < 1 || $numEmpleado > count($empleados)) {
            echo "Número inválido.\n";
        }
    }
    $indiceEmpleado = $numEmpleado - 1; 

    // --- Pedir cliente ---
    $cliente = '';
    while ($cliente == '') {
        echo "Nombre del cliente: ";
        $cliente = trim(fgets(STDIN));
        if ($cliente == '') {
            echo "El cliente no puede quedar vacío.\n";
        }
    }


    $diasValidos = array('lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado');
    $dia = '';
    $diaValido = false;

    while ($diaValido == false) {
        echo "Día (lunes a sabado, sin tildes): ";
        $dia = strtolower(trim(fgets(STDIN)));

        $diaValido = false;
        foreach ($diasValidos as $d) {
            if ($dia == $d) {
                $diaValido = true; 
            }
        }

        if ($diaValido == false) {
            echo "Día inválido. Escríbalo así: lunes, martes, miercoles, jueves, viernes o sabado.\n";
        }
    }


    $hora = 0;
    while ($hora < 8 || $hora > 18) {
        echo "Hora (entre 8 y 18): ";
        $hora = (int) trim(fgets(STDIN));
        if ($hora < 8 || $hora > 18) {
            echo "Hora inválida.\n";
        }
    }


    $serviciosSeleccionados = array(); 
    $agregarOtro = 's';

    while ($agregarOtro == 's') {

        echo "\nCatálogo de servicios:\n";
        for ($i = 0; $i < count($catalogo); $i++) {
            $numero = $i + 1;

            $precioTexto = number_format($catalogo[$i]['precio'], 0, ',', '.');
            echo $numero . ". " . $catalogo[$i]['nombre'] . " - $" . $precioTexto . " - " . $catalogo[$i]['duracion'] . " hora(s)\n";
        }

        $numServicio = 0;
        while ($numServicio < 1 || $numServicio > count($catalogo)) {
            echo "Seleccione el número del servicio: ";
            $numServicio = (int) trim(fgets(STDIN));
            if ($numServicio < 1 || $numServicio > count($catalogo)) {
                echo "Servicio inválido.\n";
            }
        }

        $indiceServicio = $numServicio - 1;
        $serviciosSeleccionados[] = $indiceServicio;

        echo "¿Desea agregar otro servicio a esta cita? (s/n): ";
        $agregarOtro = strtolower(trim(fgets(STDIN)));
    }


    $nuevaCita = array(
        'cliente'   => $cliente,
        'dia'       => $dia,
        'hora'      => $hora,
        'servicios' => $serviciosSeleccionados
    );

    $empleados[$indiceEmpleado]['citas'][] = $nuevaCita;

    echo "Cita registrada con éxito.\n\n";
}



function totalFacturadoPorEmpleado($empleados, $catalogo) {


    $nombres = array();
    $totales = array();

    foreach ($empleados as $empleado) {
        $totalEmpleado = 0;

        foreach ($empleado['citas'] as $cita) {
            foreach ($cita['servicios'] as $indiceServicio) {

                $totalEmpleado = $totalEmpleado + $catalogo[$indiceServicio]['precio'];
            }
        }

        $nombres[] = $empleado['nombre'];
        $totales[] = $totalEmpleado;
    }


    $cantidad = count($totales);

    for ($i = 0; $i < $cantidad; $i++) {
        for ($j = 0; $j < $cantidad - 1 - $i; $j++) {
            if ($totales[$j] < $totales[$j + 1]) {

                $temp = $totales[$j];
                $totales[$j] = $totales[$j + 1];
                $totales[$j + 1] = $temp;


                $tempNombre = $nombres[$j];
                $nombres[$j] = $nombres[$j + 1];
                $nombres[$j + 1] = $tempNombre;
            }
        }
    }

    echo "\n";
    printf("%-20s %s\n", "Empleado", "Total facturado");
    printf("%-20s %s\n", "--------------------", "----------------");

    for ($i = 0; $i < $cantidad; $i++) {
        $totalTexto = number_format($totales[$i], 0, ',', '.');
        printf("%-20s $%s\n", $nombres[$i], $totalTexto);
    }
    echo "\n";
}



$opcion = '';

while ($opcion != '8') {

    echo "===== MENÚ ADSO-SPA =====\n";
    echo "1. Registrar empleado\n";
    echo "2. Registrar cita\n";
    echo "3. Total facturado por empleado\n";
    echo "8. Salir\n";
    echo "Elija una opción: ";

    $opcion = trim(fgets(STDIN));

    if ($opcion == '1') {
        registrarEmpleado($empleados);

    } elseif ($opcion == '2') {
        registrarCita($empleados, $catalogo);

    } elseif ($opcion == '3') {
        totalFacturadoPorEmpleado($empleados, $catalogo);

    } elseif ($opcion == '8') {
        echo "Saliendo del sistema...\n";

    } else {
        echo "Opción inválida, intente de nuevo.\n\n";
    }
}