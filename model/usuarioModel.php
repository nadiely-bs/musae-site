<?php
require_once __DIR__.'/../config/conexao.php';

class UsuarioModel {
    // verifica se já existe uma conta que utiliza o mesmo email
    public function verificarExistenciaConta($emailUsuario) {
        $sql = "SELECT email_usuario
                FROM usuarios
                WHERE email_usuario = :emailVerif";
        
        $stmt = Conexao::getConn()->prepare($sql);
        
        $stmt->bindValue(":emailVerif", $emailUsuario);

        $stmt->execute();
        return $stmt->rowCount(); // conta quantas linhas com email igual ao informado existem
    }

    // cadastra o usuário no banco
    public function cadastrarUsuario($nomeUsuario, $sobrenomeUsuario, $emailUsuario, $senhaHash) {
        $sql = "INSERT INTO usuarios (nome_usuario, sobrenome_usuario, email_usuario, senha_usuario)
                VALUES (:n, :sn, :e, :s)";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(":n", $nomeUsuario);
        $stmt->bindValue(":sn", $sobrenomeUsuario);
        $stmt->bindValue(":e", $emailUsuario);
        $stmt->bindValue(":s", $senhaHash);

        return $stmt->execute();
    }

    // verifica a existência do login informado
    public function loginUsuario($emailUsuario, $senhaUsuario) {
        $sql = "SELECT * FROM usuarios
                WHERE email_usuario = :e";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':e', $emailUsuario);

        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senhaUsuario, $usuario['senha_usuario'])) {
            return $usuario;
        }

        return false;
    }

    // salva a imagem de perfil do usuário no banco
    public function salvarFotoUsuario($idUsuario, $fotoUsuario) {
        $sql = "UPDATE usuarios
                SET img_usuario = :f
                WHERE id_usuario = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':f', $fotoUsuario);
        $stmt->bindValue(':id', $idUsuario);

        return $stmt->execute();
    }

    // exclui a conta do usuário
    public function excluirUsuario($idUsuario) {
        $sql = "DELETE FROM usuarios
                WHERE id_usuario = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idUsuario);
        return $stmt->execute();
    }
}

?>