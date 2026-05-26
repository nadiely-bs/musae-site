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
    public function cadastrarUsuario($nomeUsuario, $emailUsuario, $senhaUsuario) {
        $senhaHash = password_hash($senhaUsuario, PASSWORD_DEFAULT); // criptografa a senha no banco

        $sql = "INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario)
                VALUES (:n, :e, :s)";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(":n", $nomeUsuario);
        $stmt->bindValue(":e", $emailUsuario);
        $stmt->bindValue(":s", $senhaHash);

        return $stmt->execute();
    }

    public function loginUsuario($email, $senha) {

        $sql = "SELECT * FROM usuarios
                WHERE email_usuario = :email";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':email', $email);

        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha_usuario'])) {
            return $usuario;
        }

        return false;
    }

    public function salvarFotoUsuario($idUsuario, $foto) {

        $sql = "UPDATE usuarios
                SET img_usuario = :foto
                WHERE id_usuario = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':foto', $foto);
        $stmt->bindValue(':id', $idUsuario);

        return $stmt->execute();
    }
}

?>