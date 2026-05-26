<?php
require_once __DIR__.'/../model/usuarioModel.php';

class UsuarioController {
    public function cadastrarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txtEnviar'])) {
            $erros = []; // armazena os erros de preenchimento do usuário
            $erroVazio = ""; // armazena um erro de campos vazios

            // sanitização básica com trim
            $nomeUsuario = trim($_POST['txtNomeUsuario']);
            $emailUsuario = trim($_POST['txtEmailUsuario']);
            $senhaUsuario = trim($_POST['txtSenhaUsuario']);
            $confSenhaUsuario = trim($_POST['txtConfSenhaUsuario']);

            // VERIFICAÇÕES
            // verifica se os campos não são vazios
            if (empty($nomeUsuario) || empty($emailUsuario) || empty($senhaUsuario) || empty($confSenhaUsuario)) {
                $erroVazio = "Por favor, preencha todos os campos.";
            }

            else {
                // verifica se o formato do email fornecido é válido
                if (!filter_var($emailUsuario, FILTER_VALIDATE_EMAIL)) {
                    $erros['email'] = "E-mail fornecido inválido.";
                }

                // verifica se as duas senhas correspondem
                if ($senhaUsuario != $confSenhaUsuario) {
                    $erros['confSenha'] = "As senhas não correspondem. Tente novamente.";
                }

                // verificam se os números de caracteres estão corretos
                // nome
                if (mb_strlen($nomeUsuario, 'UTF-8') < 5) {
                    $erros['nome'] = "O nome é muito curto. Informe um nome com no mínimo 5 caracteres.";
                }
                else if (mb_strlen($nomeUsuario, 'UTF-8') > 100 ) {
                    $erros['nome'] = "O nome é muito longo. Informe um nome com no máximo 100 caracteres.";
                }
                // email
                if (mb_strlen($emailUsuario, 'UTF-8') < 3) {
                    $erros['email'] = "O e-mail é muito curto. Informe um e-mail com no mínimo 3 caracteres.";
                }
                else if (mb_strlen($emailUsuario, 'UTF-8') > 150 ) {
                    $erros['email'] = "O e-mail é muito longo. Informe um e-mail com no máximo 150 caracteres.";
                }
                // senha 
                if (mb_strlen($senhaUsuario, 'UTF-8') < 8) {
                    $erros['senha'] = "A senha é muito curta. Informe uma senha com no mínimo 8 caracteres.";
                }
                else if (mb_strlen($senhaUsuario, 'UTF-8') > 255 ) {
                    $erros['senha'] = "A senha é muito longa. Informe uma senha com no máximo 255 caracteres.";
                }
            }

            // se houver erros
            if ($erroVazio || !empty($erros)) {
                // ajuda a manter os campos preenchidos mesmo quando dá erro, para que o usuário não tenha que digitar de novo
                $_SESSION['erroVazio'] = $erroVazio;
                $_SESSION['erros'] = $erros;

                $_SESSION['dados'] = [
                    'nome' => $nomeUsuario,
                    'email' => $emailUsuario
                ];

                header("Location: index.php?action=formCadUsuario");
                exit;
            }

            $usuario = new UsuarioModel();

            $emailExiste = $usuario->verificarExistenciaConta($emailUsuario);

            // verifica se o número de linhas retornadas com o email informado é maior que zero
            if ($emailExiste > 0) {
                    $_SESSION['mensagem'] = 'Conta já existente. Faça seu login!';
                    $_SESSION['tipoMensagem'] = 'aviso';
                    header("Location: index.php?action=formCadUsuario");
                    exit;
            } 
            else {
                $cadastro = $usuario->cadastrarUsuario($nomeUsuario, $emailUsuario, $senhaUsuario);

                if ($cadastro) {
                    $_SESSION['mensagem'] = 'Conta criada com sucesso!';
                    $_SESSION['tipoMensagem'] = 'sucesso';
                    header("Location: index.php?action=formCadUsuario");
                    exit;
                } 
                else {
                    $_SESSION['mensagem'] = 'Erro ao cadastrar usuário. Tente novamente';
                    $_SESSION['tipoMensagem'] = 'erro';
                    header("Location: index.php?action=formCadUsuario");
                    exit;
                }
            }
        }
        else { 
            echo "Acesso inválido.";
        }
    }

    public function autenticarUsuario(){

        $email = $_POST['txtEmailUsuario'];
        $senha = $_POST['txtSenhaUsuario'];

        $model = new UsuarioModel();

        $retorno = $model->loginUsuario($email, $senha);

        if($retorno)
        {
            $_SESSION['usuario'] = [
                'id_usuario' => $retorno['id_usuario'],
                'nome_usuario' => $retorno['nome_usuario'],
                'email_usuario' => $retorno['email_usuario'],
                'img_usuario' => $retorno['img_usuario'],
                'data_cadastro' => $retorno['data_cadastro_usuario']

            ];

            $_SESSION['mensagemLogin'] = 'Login realizado com sucesso!';
            $_SESSION['tipoLogin'] = 'sucesso';
            $_SESSION['abrirModalLogin'] = true;

            header('location:index.php?action=home');
            exit;
        }
        else
        {
            $_SESSION['mensagemLogin'] = 'E-mail ou senha incorretos.';
            $_SESSION['tipoLogin'] = 'erro';
            $_SESSION['abrirModalLogin'] = true;

            header('location:index.php?action=home');
            exit;
        }
    }

    public function uploadFoto() {

        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if (isset($_FILES['fotoUsuario'])) {

            $arquivo = $_FILES['fotoUsuario'];

            if ($arquivo['error'] == 0) {

                $nomeArquivo = uniqid() . '.' . pathinfo(
                    $arquivo['name'],
                    PATHINFO_EXTENSION
                );

                $caminho = 'uploads/usuarios/' . $nomeArquivo;

                move_uploaded_file(
                    $arquivo['tmp_name'],
                    $caminho
                );

                $usuarioModel = new UsuarioModel();

                $usuarioModel->salvarFotoUsuario(
                    $_SESSION['usuario']['id_usuario'],
                    $nomeArquivo
                );

                $_SESSION['usuario']['img_usuario'] = $nomeArquivo;
            }
        }

        header('Location: index.php?action=minhaConta');
        exit;
    }

    public function logoutUsuario() {
        session_unset();
        session_destroy();

        header('Location: index.php');
        exit;
    }
    
}

?>