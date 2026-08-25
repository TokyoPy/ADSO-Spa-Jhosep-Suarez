<?php
// Catálogo fijo de servicios del centro de estética
$catalogo = [
	["Nombre" => "Limpieza facial", "Precio" => 80000, "Duracion" => 2],
	["Nombre" => "Manicure", "Precio" => 35000, "Duracion" => 1],
	["Nombre" => "Pedicure", "Precio" => 40000, "Duracion" => 1],
	["Nombre" => "Masaje relajante", "Precio" => 90000, "Duracion" => 1],
	["Nombre" => "Masaje descontracturante", "Precio" => 100000, "Duracion" => 1],
	["Nombre" => "Exfoliación corporal", "Precio" => 60000, "Duracion" => 1],
	["Nombre" => "Tratamiento antiedad", "Precio" => 120000, "Duracion" => 2]
];

// Arreglo principal: cada empleado guarda adentro su propia lista de citas
$empleados = [];

// Bandera para saber si ya se cargaron los datos de prueba (bloquea dp, 1 y 2)
$datosDePruebaCargados = false;

// Registra un nuevo empleado pidiendo nombre y especialidad
function registrarEmpleado(&$empleados)
{
	while(true)
	{
		$nombre = readline("Nombre del empleado: ");
		if($nombre == "")
		{
			echo "El nombre no puede quedar vacío \n";
			continue;
		}

		$especialidad = readline("Especialidad: ");
		if($especialidad == "")
		{
			echo "La especialidad no puede quedar vacía \n";
			continue;
		}

		$empleados[] = [
			"Nombre" => $nombre,
			"Especialidad" => $especialidad,
			"Citas" => []
		];

		echo "Empleado registrado con éxito \n";

		$continuar = readline("¿Desea registrar otro empleado? (s/n): ");
		if($continuar != "s")
		{
			break;
		}
	}
}

// Registra una cita nueva para un empleado, con uno o más servicios
function registrarCita(&$empleados, $catalogo)
{
	if(count($empleados) == 0)
	{
		echo "No hay empleados registrados. Registre uno primero \n";
		return;
	}

	echo "\n---Empleados disponibles---\n";
	for($i = 0; $i < count($empleados); $i++)
	{
		echo ($i + 1) . ". " . $empleados[$i]["Nombre"] . " (" . $empleados[$i]["Especialidad"] . ")\n";
	}

	while(true)
	{
		$numEmpleado = readline("Seleccione el número del empleado: ");
		if($numEmpleado < 1 || $numEmpleado > count($empleados))
		{
			echo "Número de empleado inválido \n";
			continue;
		}
		break;
	}
	$indiceEmpleado = $numEmpleado - 1;

	while(true)
	{
		$cliente = readline("Nombre del cliente: ");
		if($cliente == "")
		{
			echo "El cliente no puede quedar vacío \n";
			continue;
		}
		break;
	}

	$diasValidos = ["lunes", "martes", "miercoles", "jueves", "viernes", "sabado"];
	while(true)
	{
		$dia = strtolower(readline("Día (lunes a sabado, sin tildes): "));

		$diaValido = false;
		foreach($diasValidos as $d)
		{
			if($dia == $d)
			{
				$diaValido = true;
			}
		}

		if(!$diaValido)
		{
			echo "Día inválido. Escríbalo así: lunes, martes, miercoles, jueves, viernes o sabado \n";
			continue;
		}
		break;
	}

	while(true)
	{
		$hora = readline("Hora (entre 8 y 18): ");
		if($hora < 8 || $hora > 18)
		{
			echo "Hora inválida \n";
			continue;
		}
		break;
	}

	$serviciosSeleccionados = [];
	while(true)
	{
		echo "\n---Catálogo de servicios---\n";
		for($i = 0; $i < count($catalogo); $i++)
		{
			$precioTexto = number_format($catalogo[$i]["Precio"], 0, ",", ".");
			echo ($i + 1) . ". " . $catalogo[$i]["Nombre"] . " - $" . $precioTexto . " - " . $catalogo[$i]["Duracion"] . " hora(s)\n";
		}

		$numServicio = readline("Seleccione el número del servicio: ");
		if($numServicio < 1 || $numServicio > count($catalogo))
		{
			echo "Servicio inválido \n";
			continue;
		}

		$indiceServicio = $numServicio - 1;

		$yaSeleccionado = false;
		foreach($serviciosSeleccionados as $indiceGuardado)
		{
			if($indiceGuardado == $indiceServicio)
			{
				$yaSeleccionado = true;
			}
		}

		if($yaSeleccionado)
		{
			echo "Ese servicio ya fue agregado a esta cita \n";
			continue;
		}

		$serviciosSeleccionados[] = $indiceServicio;

		$otro = readline("¿Desea agregar otro servicio a esta cita? (s/n): ");
		if($otro != "s")
		{
			break;
		}
	}

	$empleados[$indiceEmpleado]["Citas"][] = [
		"Cliente" => $cliente,
		"Dia" => $dia,
		"Hora" => $hora,
		"Servicios" => $serviciosSeleccionados
	];

	echo "Cita registrada con éxito \n";
}

// Suma lo facturado por cada empleado y lo muestra de mayor a menor
function totalFacturadoPorEmpleado($empleados, $catalogo)
{
	$nombres = [];
	$totales = [];

	foreach($empleados as $empleado)
	{
		$totalEmpleado = 0;
		foreach($empleado["Citas"] as $cita)
		{
			foreach($cita["Servicios"] as $indiceServicio)
			{
				$totalEmpleado = $totalEmpleado + $catalogo[$indiceServicio]["Precio"];
			}
		}
		$nombres[] = $empleado["Nombre"];
		$totales[] = $totalEmpleado;
	}

	$cantidad = count($totales);
	for($i = 0; $i < $cantidad; $i++)
	{
		for($j = 0; $j < $cantidad - 1 - $i; $j++)
		{
			if($totales[$j] < $totales[$j + 1])
			{
				$temp = $totales[$j];
				$totales[$j] = $totales[$j + 1];
				$totales[$j + 1] = $temp;

				$tempNombre = $nombres[$j];
				$nombres[$j] = $nombres[$j + 1];
				$nombres[$j + 1] = $tempNombre;
			}
		}
	}

	echo "\n---Total facturado por empleado---\n";
	for($i = 0; $i < $cantidad; $i++)
	{
		echo $nombres[$i] . " | $" . number_format($totales[$i], 0, ",", ".") . "\n";
	}
	echo " \n";
}

// Busca cuál servicio se prestó más veces en toda la semana y cuánto facturó
function servicioMasSolicitado($empleados, $catalogo)
{
	$conteo = [];
	$facturado = [];
	for($i = 0; $i < count($catalogo); $i++)
	{
		$conteo[] = 0;
		$facturado[] = 0;
	}

	foreach($empleados as $empleado)
	{
		foreach($empleado["Citas"] as $cita)
		{
			foreach($cita["Servicios"] as $indiceServicio)
			{
				$conteo[$indiceServicio] = $conteo[$indiceServicio] + 1;
				$facturado[$indiceServicio] = $facturado[$indiceServicio] + $catalogo[$indiceServicio]["Precio"];
			}
		}
	}

	$indiceMax = 0;
	for($i = 1; $i < count($conteo); $i++)
	{
		if($conteo[$i] > $conteo[$indiceMax])
		{
			$indiceMax = $i;
		}
	}

	echo "\n---Servicio más solicitado---\n";
	if($conteo[$indiceMax] == 0)
	{
		echo "Todavía no hay servicios registrados en ninguna cita \n";
	}
	else
	{
		echo "Servicio: " . $catalogo[$indiceMax]["Nombre"] . "\n";
		echo "Veces prestado: " . $conteo[$indiceMax] . "\n";
		echo "Total facturado por ese servicio: $" . number_format($facturado[$indiceMax], 0, ",", ".") . "\n";
	}
	echo " \n";
}

// Pregunta un día y muestra todas las citas de ese día ordenadas por hora
function agendaDeUnDia($empleados, $catalogo)
{
	$diasValidos = ["lunes", "martes", "miercoles", "jueves", "viernes", "sabado"];
	while(true)
	{
		$diaConsultado = strtolower(readline("¿De qué día desea ver la agenda?: "));

		$diaValido = false;
		foreach($diasValidos as $d)
		{
			if($diaConsultado == $d)
			{
				$diaValido = true;
			}
		}

		if(!$diaValido)
		{
			echo "Día inválido. Escríbalo así: lunes, martes, miercoles, jueves, viernes o sabado \n";
			continue;
		}
		break;
	}

	$empleadoLista = [];
	$clienteLista = [];
	$horaLista = [];
	$serviciosLista = [];

	foreach($empleados as $empleado)
	{
		foreach($empleado["Citas"] as $cita)
		{
			if($cita["Dia"] == $diaConsultado)
			{
				$nombresServicios = "";
				foreach($cita["Servicios"] as $indiceServicio)
				{
					$nombresServicios = $nombresServicios . $catalogo[$indiceServicio]["Nombre"] . ", ";
				}

				$empleadoLista[] = $empleado["Nombre"];
				$clienteLista[] = $cita["Cliente"];
				$horaLista[] = $cita["Hora"];
				$serviciosLista[] = $nombresServicios;
			}
		}
	}

	if(count($horaLista) == 0)
	{
		echo "No hay citas registradas ese día \n";
		return;
	}

	$cantidad = count($horaLista);
	for($i = 0; $i < $cantidad; $i++)
	{
		for($j = 0; $j < $cantidad - 1 - $i; $j++)
		{
			if($horaLista[$j] > $horaLista[$j + 1])
			{
				$temp = $horaLista[$j];
				$horaLista[$j] = $horaLista[$j + 1];
				$horaLista[$j + 1] = $temp;

				$temp = $empleadoLista[$j];
				$empleadoLista[$j] = $empleadoLista[$j + 1];
				$empleadoLista[$j + 1] = $temp;

				$temp = $clienteLista[$j];
				$clienteLista[$j] = $clienteLista[$j + 1];
				$clienteLista[$j + 1] = $temp;

				$temp = $serviciosLista[$j];
				$serviciosLista[$j] = $serviciosLista[$j + 1];
				$serviciosLista[$j + 1] = $temp;
			}
		}
	}

	echo "\n---Agenda del día " . $diaConsultado . "---\n";
	for($i = 0; $i < $cantidad; $i++)
	{
		echo $horaLista[$i] . ":00 | " . $empleadoLista[$i] . " | " . $clienteLista[$i] . " | " . $serviciosLista[$i] . "\n";
	}
	echo " \n";
}

// Revisa si algún empleado tiene dos citas que se solapan en el tiempo
function deteccionDeConflictos($empleados, $catalogo)
{
	$hayConflictos = false;

	foreach($empleados as $empleado)
	{
		$citas = $empleado["Citas"];
		$cantidad = count($citas);

		for($i = 0; $i < $cantidad; $i++)
		{
			for($j = $i + 1; $j < $cantidad; $j++)
			{
				if($citas[$i]["Dia"] != $citas[$j]["Dia"])
				{
					continue;
				}

				$duracionA = 0;
				foreach($citas[$i]["Servicios"] as $indiceServicio)
				{
					$duracionA = $duracionA + $catalogo[$indiceServicio]["Duracion"];
				}
				$duracionB = 0;
				foreach($citas[$j]["Servicios"] as $indiceServicio)
				{
					$duracionB = $duracionB + $catalogo[$indiceServicio]["Duracion"];
				}

				$inicioA = $citas[$i]["Hora"];
				$finA = $inicioA + $duracionA;
				$inicioB = $citas[$j]["Hora"];
				$finB = $inicioB + $duracionB;

				if($inicioA < $finB && $inicioB < $finA)
				{
					$hayConflictos = true;
					echo "Conflicto con " . $empleado["Nombre"] . " el día " . $citas[$i]["Dia"] . ": ";
					echo $citas[$i]["Cliente"] . " (" . $inicioA . ":00 a " . $finA . ":00) se cruza con ";
					echo $citas[$j]["Cliente"] . " (" . $inicioB . ":00 a " . $finB . ":00)\n";
				}
			}
		}
	}

	echo "\n---Detección de conflictos---\n";
	if(!$hayConflictos)
	{
		echo "No se encontraron conflictos de agenda \n";
	}
	echo " \n";
}

// Calcula la comisión de cada empleado y el bono para quien más facturó
function liquidacionDeComisiones($empleados, $catalogo)
{
	$nombres = [];
	$totales = [];
	$numCitas = [];

	foreach($empleados as $empleado)
	{
		$totalEmpleado = 0;
		foreach($empleado["Citas"] as $cita)
		{
			foreach($cita["Servicios"] as $indiceServicio)
			{
				$totalEmpleado = $totalEmpleado + $catalogo[$indiceServicio]["Precio"];
			}
		}
		$nombres[] = $empleado["Nombre"];
		$totales[] = $totalEmpleado;
		$numCitas[] = count($empleado["Citas"]);
	}

	$indiceMax = 0;
	for($i = 1; $i < count($totales); $i++)
	{
		if($totales[$i] > $totales[$indiceMax])
		{
			$indiceMax = $i;
		}
	}

	echo "\n---Liquidación de comisiones---\n";
	for($i = 0; $i < count($nombres); $i++)
	{
		if($numCitas[$i] >= 6)
		{
			$porcentaje = 0.12;
		}
		else
		{
			$porcentaje = 0.08;
		}

		$comision = $totales[$i] * $porcentaje;

		$bono = 0;
		if($i == $indiceMax)
		{
			$bono = 50000;
		}

		$totalAPagar = $comision + $bono;

		echo $nombres[$i] . " | Citas: " . $numCitas[$i] . " | Facturado: $" . number_format($totales[$i], 0, ",", ".");
		echo " | Comisión: $" . number_format($comision, 0, ",", ".") . " | Bono: $" . number_format($bono, 0, ",", ".");
		echo " | Total a pagar: $" . number_format($totalAPagar, 0, ",", ".") . "\n";
	}
	echo " \n";
}

// Carga datos de prueba fijos para no tener que digitar todo a mano
function cargarDatosDePrueba(&$empleados)
{
	$empleados = [
		[
			"Nombre" => "Laura Gómez",
			"Especialidad" => "Manicurista",
			"Citas" => [
				["Cliente" => "Ana Pérez", "Dia" => "lunes", "Hora" => 9, "Servicios" => [1]],
				["Cliente" => "Marta Ruiz", "Dia" => "lunes", "Hora" => 10, "Servicios" => [1, 2]],
				["Cliente" => "Diana López", "Dia" => "martes", "Hora" => 9, "Servicios" => [1]],
				["Cliente" => "Carla Vidal", "Dia" => "miercoles", "Hora" => 14, "Servicios" => [2]]
			]
		],
		[
			"Nombre" => "Pedro Ramírez",
			"Especialidad" => "Masajista",
			"Citas" => [
				["Cliente" => "Julián Soto", "Dia" => "lunes", "Hora" => 8, "Servicios" => [3]],
				["Cliente" => "Esteban Cruz", "Dia" => "lunes", "Hora" => 8, "Servicios" => [4]],
				["Cliente" => "Nicolás Peña", "Dia" => "martes", "Hora" => 10, "Servicios" => [3, 5]],
				["Cliente" => "Andrés Gil", "Dia" => "jueves", "Hora" => 15, "Servicios" => [4]],
				["Cliente" => "Felipe Rojas", "Dia" => "viernes", "Hora" => 9, "Servicios" => [3]]
			]
		],
		[
			"Nombre" => "Sofía Torres",
			"Especialidad" => "Esteticista",
			"Citas" => [
				["Cliente" => "Valentina Mora", "Dia" => "miercoles", "Hora" => 9, "Servicios" => [0]],
				["Cliente" => "Camila Rincón", "Dia" => "miercoles", "Hora" => 11, "Servicios" => [0, 6]],
				["Cliente" => "Isabella Cano", "Dia" => "jueves", "Hora" => 9, "Servicios" => [6]],
				["Cliente" => "Daniela Ortiz", "Dia" => "sabado", "Hora" => 10, "Servicios" => [0]]
			]
		],
		[
			"Nombre" => "Miguel Ángel Ruiz",
			"Especialidad" => "Cosmetólogo",
			"Citas" => [
				["Cliente" => "Santiago Vargas", "Dia" => "viernes", "Hora" => 11, "Servicios" => [5, 2]],
				["Cliente" => "Mariana Duarte", "Dia" => "sabado", "Hora" => 13, "Servicios" => [6, 1]]
			]
		]
	];

	echo "Datos de prueba cargados exitosamente (4 empleados, 15 citas) \n";
}

echo "-----Sistema de agenda ADSO-SPA-----\n";
echo " \n";

// Bucle del menú principal, se repite hasta que el usuario elija salir
while(true)
{
	echo "\n-----Menú ADSO-SPA-----\n";
	echo "1. Registrar empleado \n";
	echo "2. Registrar cita \n";
	echo "3. Total facturado por empleado \n";
	echo "4. Servicio más solicitado \n";
	echo "5. Agenda de un día \n";
	echo "6. Detección de conflictos \n";
	echo "7. Liquidación de comisiones \n";
	echo "8. Salir \n";
	$opcion = readline("-->");

	// Opción 1: registrar empleado, deshabilitada si ya se cargaron datos de prueba
	if($opcion == 1)
	{
		if($datosDePruebaCargados)
		{
			echo "Esta opción no está disponible porque ya se cargaron los datos de prueba \n";
		}
		else
		{
			registrarEmpleado($empleados);
		}
	}
	// Opción 2: registrar cita, deshabilitada si ya se cargaron datos de prueba
	else if($opcion == 2)
	{
		if($datosDePruebaCargados)
		{
			echo "Esta opción no está disponible porque ya se cargaron los datos de prueba \n";
		}
		else
		{
			registrarCita($empleados, $catalogo);
		}
	}
	// Opción 3: total facturado por empleado
	else if($opcion == 3)
	{
		totalFacturadoPorEmpleado($empleados, $catalogo);
	}
	// Opción 4: servicio más solicitado
	else if($opcion == 4)
	{
		servicioMasSolicitado($empleados, $catalogo);
	}
	// Opción 5: agenda de un día
	else if($opcion == 5)
	{
		agendaDeUnDia($empleados, $catalogo);
	}
	// Opción 6: detección de conflictos de agenda
	else if($opcion == 6)
	{
		deteccionDeConflictos($empleados, $catalogo);
	}
	// Opción 7: liquidación de comisiones
	else if($opcion == 7)
	{
		liquidacionDeComisiones($empleados, $catalogo);
	}
	// Opción 8: salir del programa
	else if($opcion == 8)
	{
		echo "Saliendo del sistema... \n";
		break;
	}
	// Opción oculta "dp": carga los datos de prueba una sola vez
	else if($opcion == "dp")
	{
		if($datosDePruebaCargados)
		{
			echo "Esta opción no está disponible porque los datos de prueba ya fueron cargados \n";
		}
		else
		{
			cargarDatosDePrueba($empleados);
			$datosDePruebaCargados = true;
		}
	}
	else
	{
		echo "Opción no válida \n";
	}
}