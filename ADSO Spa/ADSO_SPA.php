<?php
$catalogo = [
	["Nombre" => "Limpieza facial", "Precio" => 80000, "Duracion" => 2],
	["Nombre" => "Manicure", "Precio" => 35000, "Duracion" => 1],
	["Nombre" => "Pedicure", "Precio" => 40000, "Duracion" => 1],
	["Nombre" => "Masaje relajante", "Precio" => 90000, "Duracion" => 1],
	["Nombre" => "Masaje descontracturante", "Precio" => 100000, "Duracion" => 1],
	["Nombre" => "Exfoliación corporal", "Precio" => 60000, "Duracion" => 1],
	["Nombre" => "Tratamiento antiedad", "Precio" => 120000, "Duracion" => 2]
];



$empleados = [];

echo "-----Sistema de agenda ADSO-SPA-----\n";
echo " \n";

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

		$serviciosSeleccionados[] = $numServicio - 1;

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

while(true)
{
	echo "\n-----Menú ADSO-SPA-----\n";
	echo "1. Registrar empleado \n";
	echo "2. Registrar cita \n";
	echo "3. Total facturado por empleado \n";
	echo "8. Salir \n";
	$opcion = readline("-->");

	if($opcion == 1)
	{
		registrarEmpleado($empleados);
	}
	else if($opcion == 2)
	{
		registrarCita($empleados, $catalogo);
	}
	else if($opcion == 3)
	{
		totalFacturadoPorEmpleado($empleados, $catalogo);
	}
	else if($opcion == 8)
	{
		echo "Saliendo del sistema... \n";
		break;
	}
	else
	{
		echo "Opción no válida \n";
	}
}