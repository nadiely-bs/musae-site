<?php
require_once __DIR__.'/../model/usuarioModel.php';

class UsuarioController {
    public function cadastrarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txtEnviarUsuario'])) {
            $errosCadastro = []; // armazena os erros de preenchimento do usuário
            $erroVazioCadastro = ""; // armazena um erro de campos vazios

            // sanitização básica com trim e tratamento de isset integrado (usando ??)
            $nomeUsuario = trim($_POST['txtNomeUsuario'] ?? '');
            $sobrenomeUsuario = trim($_POST['txtSobrenomeUsuario'] ?? '');
            $emailUsuario = trim($_POST['txtEmailUsuario'] ?? '');
            $senhaUsuario = trim($_POST['txtSenhaUsuario'] ?? '');
            $confSenhaUsuario = trim($_POST['txtConfSenhaUsuario'] ?? '');

            // VERIFICAÇÕES
            // verifica se os campos não estão vazios
            if (empty($nomeUsuario) || empty($sobrenomeUsuario) || empty($emailUsuario) || empty($senhaUsuario) || empty($confSenhaUsuario)) {
                $erroVazioCadastro = "Por favor, preencha todos os campos.";
            }
            else {
                // verifica formato do email
                if (!filter_var($emailUsuario, FILTER_VALIDATE_EMAIL)) {
                    $errosCadastro['email'] = "E-mail fornecido inválido.";
                }

                // verifica se as duas senhas correspondem
                if ($senhaUsuario != $confSenhaUsuario) {
                    $errosCadastro['confSenha'] = "As senhas não correspondem. Tente novamente.";
                }

                // validação de tamanho - nome
                if (mb_strlen($nomeUsuario, 'UTF-8') < 2) {
                    $errosCadastro['nome'] = "O nome deve ter no mínimo 2 caracteres.";
                }
                else if (mb_strlen($nomeUsuario, 'UTF-8') > 16 ) {
                    $errosCadastro['nome'] = "O nome deve ter no máximo 16 caracteres.";
                }

                // validação de tamanho - sobrenome
                if (mb_strlen($sobrenomeUsuario, 'UTF-8') < 2) {
                    $errosCadastro['sobrenome'] = "O sobrenome deve ter no mínimo 2 caracteres.";
                }
                else if (mb_strlen($sobrenomeUsuario, 'UTF-8') > 70 ) {
                    $errosCadastro['sobrenome'] = "O sobrenome deve ter no máximo 70 caracteres.";
                }

                // validação de tamanho - email (filter_var já verificou tamanho mínimo)
                if (mb_strlen($emailUsuario, 'UTF-8') > 150 ) {
                    $errosCadastro['email'] = "O e-mail deve ter no máximo 150 caracteres.";
                }

                // validação de tamanho - senha 
                if (mb_strlen($senhaUsuario, 'UTF-8') < 8) {
                    $errosCadastro['senha'] = "A senha deve ter no mínimo 8 caracteres.";
                }
                else if (mb_strlen($senhaUsuario, 'UTF-8') > 255 ) {
                    $errosCadastro['senha'] = "A senha deve ter no máximo 255 caracteres.";
                }
            }

            // se houver erros
            if ($erroVazioCadastro || !empty($errosCadastro)) {
                // ajuda a manter os campos preenchidos mesmo quando dá erro, para que o usuário não tenha que digitar de novo
                $_SESSION['erroVazioCadastro'] = $erroVazioCadastro;
                $_SESSION['errosCadastro'] = $errosCadastro;

                $_SESSION['dadosCadastro'] = [
                    'nome' => $nomeUsuario,
                    'sobrenome' => $sobrenomeUsuario,
                    'email' => $emailUsuario
                ];

                header("Location: index.php?action=cadastroUsuario");
                exit;
            }

            $usuarioModel = new UsuarioModel();

            $emailExiste = $usuarioModel->verificarExistenciaConta($emailUsuario);

            // verifica se o número de linhas retornadas com o email informado é maior que zero
            if ($emailExiste > 0) {
                    $_SESSION['mensagemCadastro'] = 'Conta já existente. Faça seu login.';
                    $_SESSION['tipoMensagemCadastro'] = 'aviso';
                    header("Location: index.php?action=cadastroUsuario");
                    exit;
            } 
            else {
                $senhaHash = password_hash($senhaUsuario, PASSWORD_DEFAULT); // criptografa a senha no banco

                $cadastro = $usuarioModel->cadastrarUsuario($nomeUsuario, $sobrenomeUsuario, $emailUsuario, $senhaHash);

                if ($cadastro) {
                    $_SESSION['mensagemCadastro'] = 'Conta criada com sucesso! Faça seu login.';
                    $_SESSION['tipoMensagemCadastro'] = 'sucesso';
                    $_SESSION['abrirModalLogin'] = true;

                    header("Location: index.php?action=cadastroUsuario");
                    exit;
                }
                else {
                    $_SESSION['mensagemCadastro'] = 'Erro ao cadastrar usuário. Tente novamente';
                    $_SESSION['tipoMensagemCadastro'] = 'erro';
                    header("Location: index.php?action=cadastroUsuario");
                    exit;
                }
            }
        }
        else { 
            echo "Acesso inválido.";
        }
    }

    public function autenticarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txtEnviarLogin'])) {
            $erroVazioLogin = ""; // armazena um erro de campos vazios

            // captura de onde o usuário veio
            $redirectUrl = $_SERVER['HTTP_REFERER'] ?? 'index.php?action=home';

            // sanitização básica com trim
            $emailUsuario = isset($_POST['txtEmailUsuarioLogin']) ? trim($_POST['txtEmailUsuarioLogin']) : '';
            $senhaUsuario = isset($_POST['txtSenhaUsuarioLogin']) ? trim($_POST['txtSenhaUsuarioLogin']) : '';

            // verifica se os campos não estão vazios
            if (empty($emailUsuario) || empty($senhaUsuario)) {
                $erroVazioLogin = "Por favor, preencha todos os campos.";
            }

            // se houver erro de campo vazio
            if ($erroVazioLogin) {
                $_SESSION['erroVazioLogin'] = $erroVazioLogin;
                $_SESSION['abrirModalLogin'] = true;
                
                // guarda o e-mail digitado para não apagar o campo da modal
                $_SESSION['dadosLogin'] = [
                    'email' => $emailUsuario
                ];

                header("Location: " . $redirectUrl);
                exit;
            }

            // se passar na verificação, chama o model
            $model = new UsuarioModel();
            $retorno = $model->loginUsuario($emailUsuario, $senhaUsuario);

            if ($retorno) {
                // guarda os dados do usuário logado na sessão
                $_SESSION['usuario'] = [
                    'id_usuario' => $retorno['id_usuario'],
                    'nome_usuario' => $retorno['nome_usuario'],
                    'sobrenome_usuario' => $retorno['sobrenome_usuario'],
                    'email_usuario' => $retorno['email_usuario'],
                    'img_usuario' => $retorno['img_usuario'],
                    'data_cadastro' => $retorno['data_cadastro_usuario']
                ];

                $_SESSION['mensagemLogin'] = 'Login realizado com sucesso!';
                $_SESSION['tipoMensagemLogin'] = 'sucesso';
                $_SESSION['abrirModalLogin'] = true;

                header('Location: index.php?action=home');
                exit;
            } 
            else {
                // se as credenciais estiverem incorretas
                $_SESSION['mensagemLogin'] = 'E-mail ou senha incorretos.';
                $_SESSION['tipoMensagemLogin'] = 'aviso';
                $_SESSION['abrirModalLogin'] = true;

                // mantém o e-mail digitado mesmo se errar a senha
                $_SESSION['dadosLogin'] = [
                    'email' => $emailUsuario
                ];

                header("Location: " . $redirectUrl);
                exit;
            }
        } 
        else {
            echo "Acesso inválido.";
        }
    }

    // OTIMIZAR
    public function uploadFotoUsuario() {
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

        header('Location: index.php?action=contaUsuario');
        exit;
    }

    public function logoutUsuario() {
        session_unset();
        session_destroy();

        header('Location: index.php');
        exit;
    }

    public function excluirUsuario() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?action=home');
            exit;
        }

        $idUsuario = $_SESSION['usuario']['id_usuario'];

        $usuarioModel = new UsuarioModel();

        $usuario = $_SESSION['usuario'];

        if (!empty($usuario['img_usuario'])) {
            $arquivo = 'uploads/usuarios/' . $usuario['img_usuario'];

            if (file_exists($arquivo)) {
                unlink($arquivo);
            }
        }

        $usuarioModel->excluirUsuario($idUsuario);

        session_unset();
        session_destroy();

        header('Location: index.php?action=home');
        exit;
    }
}

?>