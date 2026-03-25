<?php 
        header('Content-type: application\json');
        echo json_encode($_SERVER["REQUEST_METHOD"]);

?>