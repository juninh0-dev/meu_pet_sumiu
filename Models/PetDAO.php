<?php 
    class petDAO extends Conexao {

        public function __construct() {
            parent:: __construct();
        }

        public function buscar_pets() {
        
        }

        public function inserir($Pet) {
            $sql = "INSERT INTO pets (nome, idade , raca , porte, local, data, imagem, cor_olhos, cor, observacoes, situacao, usuario_id)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

        $stm->bindValue(1,$Pet->getNome());
        $stm->bindValue(2,$Pet->getIdade());
        $stm->bindValue(3,$Pet->getRaca());
        $stm->bindValue(4,$Pet->getPorte());
        $stm->bindValue(5,$Pet->getLocal());
        $stm->bindValue(6,$Pet->getData());
        $stm->bindValue(7,$Pet->getImagem());
        $stm->bindValue(8,$Pet->getCor_olhos());
        $stm->bindValue(9,$Pet->getCor());
        $stm->bindValue(10,$Pet->getObservacoes());
        $stm->bindValue(11,$Pet->getSituacao());
        $stm->bindValue(12,$Pet->getUsuario() -> getId_usuario());
        $stm->execute();
        $this->db = null;
        return "Pet inserido com sucesso";
        }


    } //fim da class
?>