<?php 
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

class Chamado{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function listarTodos(): array{
        $sql = "SELECT * FROM chamados ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    //Busca chamado por id 
    public function buscarPorId(int $id): ? array{
        $sql = "SELECT * FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    //Criar chamado
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'):
    bool{
        $sql = "INSERT INTO chamados(titulo, descricao, prioridade) Values (:titulo, :descricao, :prioridade)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    //Criar chamado
    public function atualizar(string $id, string $titulo, string $descricao, string $prioridade = 'Media'):
    bool{
        $sql = "UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function excluir(int $id){
        $sql = "DELETE FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Trecho adicionado em app/Controllers/ChamadoController.php
    public function filtrar(string $status): void
    {
    $statusDecodificado = urldecode($status);
    $chamadoModel = new Chamado();
    $lista = $chamadoModel->listarPorStatus($statusDecodificado);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    
}
?>