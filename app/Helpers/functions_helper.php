<?php

//recupera toda la info desde session, no es necesario entregar parametros
function showFlashMessage($section = null)
{
  $session = session();

  $map = [
    'error' => 'alert-danger',
    'errors' => 'alert-danger',
    'success' => 'alert-success'
  ];

  foreach($map as $key => $class){
    $flashKey = $section ? $key.'_'.$section : $key;
    if(!$session->has($flashKey)){
      continue;
    }

    $message = $session->getFlashdata($flashKey);
    if(is_array($message) ){
      $message = implode('<br>', $message);
    }
    echo '
    <div class="alert alert-dismissible fade show '.$class.'">
      <small>'.$message.'</small>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
  }
}


function sendEmail($send_to, $send_cc, $subject, $message, $attach){
  $email = \Config\Services::email();

  $config = Array(
      'protocol'    => getenv('email.default.protocol'),
      'mailType'    => "html",
      'SMTPHost'    => getenv('email.default.smtphost'),
      'SMTPPort'    => (int)getenv('email.default.smtpport'),
      'SMTPUser'    => getenv('email.default.smtpuser'),
      'SMTPPass'    => getenv('email.default.smtppass'),
      'SMTPCrypto'  => getenv('email.default.smtpcrypto'),
      'CRLF'        => "\r\n",
      'newline'	    => "\r\n"
    );

  $email->initialize($config);

  $email->setFrom('noreply@lukasparaemprender.cl', 'Lukas para Emprender');
  $email->setTo($send_to);

  if (!empty($send_cc)) { $email->setCC($send_cc); }

  if (!empty($attach)) { $email->attach($attach); }

  $email->setSubject($subject);
  $email->setMessage($message);
  
  if (!$email->send()) {
    //echo $email->printDebugger();
    return false;
  }

  return true;

}//end send_email


function native_group($selected){
  //var_dump($selected);
  $db = db_connect();
  $data = $db->table('native_group')->orderBy('name', 'ASC')->get()->getResultArray();
  $group_list = '';

  for ($i=0; $i < count($data); $i++) {

    $select = ( $data[$i]['id'] == $selected ) ? 'selected' : '';

    $group_list = $group_list.'<option value="'.$data[$i]['id'].'" '.$select.'>'.$data[$i]['name'].'</option>';
  }

  return $group_list;
}

function bancos($selected){
  $bancos = array("Banco Estado","Banco de Chile","Banco Bci","Banco Santander","Banco BICE","Banco Condell","Banco CrediChile","Banco Edwards Citi","Banco Falabella","Banco Internacional","Banco Itaú","Banco Ripley","Banco Security","Scotiabank");

  for ($a=0; $a < count($bancos); $a++) {
    $aux = '';
    if( $bancos[$a] == $selected ){
      $aux = 'selected';
    }
    echo '<option value="'.$bancos[$a].'" '.$aux.'>'.$bancos[$a].'</option>';
  }
}

function cuentas($selected){
  $cuentas = array("Cuenta RUT","Cuenta Corriente","Cuenta Vista","Cuenta Ahorro");

  for ($a=0; $a < count($cuentas); $a++) {
    $aux = '';
    if( $cuentas[$a] == $selected ){
      $aux = 'selected';
    }
    echo '<option value="'.$cuentas[$a].'" '.$aux.'>'.$cuentas[$a].'</option>';
  }
}


function reorderAnswersPerQuestion($query)
{
  $order = [];
  for ($i=0; $i < count($query); $i++) {
    $key1 = $query[$i]['section'];
    $key2 = $query[$i]['question_number'];

    $order[$key1][$key2] = $query[$i]['answer'];
  }

  return $order;
}

function manageFiles_v2($section, $files, $type, $directory)
{
  if(!is_dir($directory)){
    mkdir($directory, 0777, true);
  }

  foreach ($files as $index => $file) {
    if( !$file->isValid() || $file->getSize() == 0 ){
      continue;
    }
    $realIndex = $file->getName() ? $index : $index;
    $extension = $file->getClientExtension();
    $newName = "{$section}_{$realIndex}_{$type}.{$extension}"; // Format: [section]_[file number]_[comp, file or video].[extension]

    //elimina el archivo anterior de la misma pregunta
    $exiting = glob($directory . "{$section}_{$index}_{$type}.*");
    foreach ($exiting as $old) {
      unlink($old);
    }

    try{
      $file->move($directory, $newName, true);
    }catch( \Throwable $e){
      return false;
    }
  }

  return true;

}


//cuenta la cantidad de archivos subidos por usuarios/form
function uploadedFiles(string $survey_id, string $user_id): array
{
    $userfiles_dir = ROOTPATH . 'public/uploads/usuarios/' . $user_id . '/' . $survey_id . '/';
    
    if (!is_dir($userfiles_dir)) {
        return [];
    }
    return array_filter(scandir($userfiles_dir), function ($file) use ($userfiles_dir) {
        return $file !== '.' 
            && $file !== '..' 
            && $file !== 'index.html'
            && is_file($userfiles_dir . $file);
    });
}


//funcion que verifica si las respuestas del formulario tienen informacion
function allAnswersFilled(array $answers): bool
{
    foreach ($answers as $section) {
        foreach ($section as $answer) {
            if (trim($answer) === '') {
                return false;
            }
        }
    }
    return true;
}

?>