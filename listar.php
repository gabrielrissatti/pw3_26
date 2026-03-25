<?php 
  //o trecho abaixo serve exibirmos o conteúdo somente 
  //se a chamada for GET
    if($_SERVER["REQUEST_METHOD"]=="GET")
    {
        //agora vamos indicar que o conteúdo do arquivo 
        //é um JSON
        header('Content-type: application\json');
        $response ="Boa noite";
        echo json_encode($response);                    
    }
    else
    {
      header('Content-type: application\json');
      echo json_encode($_SERVER["REQUEST_METHOD"]);
    }
?>