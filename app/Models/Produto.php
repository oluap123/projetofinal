<?php
namespace App\Models;

use PDO;
use App\Core\Database;  

class Produto
{
    // Retorna todos os usuários não deletados (soft delete)
    public static function buscarTodos()
    {
        // Inicia a conexão com o BD
        $pdo = Database::conectar();

        $sql = "SELECT * FROM produtos WHERE deleted_at IS NULL ORDER BY id_produto DESC";
        
        // Retorna o resultado do Script SQL
        return $pdo->query($sql)->fetchAll();
    }

    // Retorna um usuário pelo ID
    public static function buscarPorId($id)
    {
        // Inicia a conexão com o BD
        $pdo = Database::conectar();

        $sql = "SELECT * FROM produtos WHERE deleted_at IS NULL AND id_produto = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Insere um novo usuário no banco
    public static function salvar($dados) {
        try {
        $pdo = Database::conectar();

        $sql = "INSERT INTO produtos
            (nome, descricao, quantidade, valor)
            VALUES 
            (:nome, :descricao, :quantidade, :valor)";

        // Prepara o SQL para ser inserido no BD limpando códigos maliciosos
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nome', $dados['nome'], PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $dados['descricao'], PDO::PARAM_STR);
        $stmt->bindParam(':quantidade', $dados['quantidade'], PDO::PARAM_STR);
        $stmt->bindParam(':valor', $dados['valor'], PDO::PARAM_STR);
        
        $stmt->execute();

        // Retorna o ID do registro no BD
        return (int) $pdo->lastInsertId();
        } catch (PDOException $e) {
            echo "Erro ao inserir: " . $e->getMessage();
            exit;
        }
    }

}
