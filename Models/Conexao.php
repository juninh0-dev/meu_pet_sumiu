<?php

abstract class Conexao {
  public function __construct(
    protected $db = null
  ) {
    $parametros = "mysql:host=localhost;dbname=meupetsumiu;charset=utf8mb4";

    try {
      $this->db = new PDO($parametros, $db_username, $db_password);
    }
    catch (PDOException $e) {
      echo $e->getMessage();
      echo $e->getCode();
      die("Erro na conexão com o banco");
    }
  }
}

?>