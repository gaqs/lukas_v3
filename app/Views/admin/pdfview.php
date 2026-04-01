<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title></title>
</head>
<style>
  table, th, td {
  border: 1px solid Gainsboro;
  border-collapse: collapse;
  padding: 5px;
}
</style>

<body>
  <?php
   $json = json_decode($questions);
   $formulario = (array) $json->formulario;

  echo '<h2> Postulación Categoría '.$json->nombre.'</h2>';

  echo '<h3>Datos Básicos</h3>';

  echo '
  <b>Nombre:</b> ' . $user->name.' '.$user->lastname . '
  <br><b>Cumpleaños:</b> ' . $user->birthday. '
  <br><b>Sexo:</b> ' . $user->sex . '
  <br><b>RUT:</b> ' . $user->rut . '
  <br><b>Direccion:</b> ' . $user->address . '
  <br><b>Telefono:</b> ' . $user->phone . '
  <br><b>Correo:</b> ' . $user->email . '
  <br><b>Correo opcional:</b> ' . $user->optional_email . '
  <br><b>Banco:</b> ' . $bank->name . '
  <br><b>Cuenta:</b> ' . $bank->type . '
  <br><b>Numero:</b> ' . $bank->number . '<br><br>';


 

  echo '<h3>Formulario</h3>';

  for ($i = 0; $i < count($formulario); $i++) {

    if (isset($formulario[$i]->datos) && $formulario[$i]->datos != '') {
      $count = 0;
      foreach ($formulario[$i]->datos as $key) {
        echo ($count + 1) . '<b>.- ' . $key->pregunta . '</b><br>';
        echo ($answers[0][$count] ?? null) . '<br><br>';
        $count++;
      }
    }

    if (isset($formulario[$i]->cuestionario)) {
      $count = 0; //contador numero formulario
      foreach ($formulario[$i]->cuestionario as $key) {
        if (isset($key->pregunta)) {
          echo ($count + 1) . '.- ' . $key->pregunta . '<br><br><b>Respuesta.</b><br>' . ($answers[1][$count] ?? null) . '<br><br>';
          $count++;
        }
      }
    }

  }
  ?>
</body>

</html>