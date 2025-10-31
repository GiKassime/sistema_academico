<?php
require_once(__DIR__ . "/../service/PerfilService.php");
require_once(__DIR__ . "/../service/ArquivoService.php");
require_once(__DIR__ . "/../dao/UsuarioDAO.php");


class PerfilController
{
    private PerfilService $perfilService;
    private ArquivoService $arquivoService;
    private UsuarioDAO $usuarioDAO;

    public function __construct()
    {
        $this->perfilService = new PerfilService();
        $this->arquivoService = new ArquivoService();
        $this->usuarioDAO = new UsuarioDAO();
    }
    public function atualizar(array $foto, Usuario $usuario)
    {
        $erros = $this->perfilService->validar($foto);
        if (!$erros) {
            $fotoAnterior = $usuario->getImgPerfil();

            // Salvar o arquivo em um diretório arquivos
            $arquivo = $this->arquivoService->salvarArquivo($foto);
            if ($arquivo) {
                $usuario->setImgPerfil($arquivo);
                $erro = $this->usuarioDAO->alterar($usuario);
                if ($erro) {
                    array_push($erros, "Erro ao salvar a foto de perfil!");
                    if (AMB_DEV)
                        array_push($erros, $erro->getMessage());
                } else {
                    //remover a foto anterior  s existir
                    if ($fotoAnterior) {
                        $this->arquivoService->removerArquivo($fotoAnterior);
                    }
                    header("Location: perfil.php?msg=1");
                }
            } else {
                array_push($erros, "Erro ao salvar o arquivo");
            }
            //Atualizar o registro no bdd
            return $erros;
        }
        return $erros;
    }
}
