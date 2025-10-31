<?php
include_once(__DIR__ . "/../login/validar.php");
include_once(__DIR__ . "/../../controller/LoginController.php");
include_once(__DIR__ . "/../../controller/PerfilController.php");


//Carregar o objeto referente ao usuário logado
$usuario = null;
$loginCont = new LoginController();
$usuario = $loginCont->getUsuarioLogado();
if (!$usuario) {
    echo "Usuário não encontrado!";
    exit;
}
//carregar msg de sucesso de acordo com o parametro get
$msgSucesso = $_GET['msg'] ?? null;
if ($msgSucesso && $msgSucesso == 1) {
    $msgSucesso = "Foto de perfil atualizada com sucesso!";
}
$msgErro = "";
//TODO - Receber os dados do formulário

//verificar se o usuário já clicopu no gravar
if (isset($_FILES["foto"])) {
    $foto = $_FILES["foto"];
    $perfilCont = new PerfilController();
    $erros = $perfilCont->atualizar($foto, $usuario);
    if ($erros) {
        $msgErro = implode("<br>", $erros);
    }else{
        header("Location:".URL_BASE."/view/perfil/perfil.php?msg=1");
    }
}

//Inclusão do header e do Menu
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");
?>

<h3 class="text-center">
    Perfil
</h3>

<div class="row mt-2">
    <div class="col-12 mb-2">
        <span class="fw-bold">Nome:</span>
        <span><?= $usuario->getNome() ?></span>
    </div>

    <div class="col-12 mb-2">
        <span class="fw-bold">Login:</span>
        <span><?= $usuario->getLogin() ?></span>
    </div>

    <div class="col-12 mb-2">
        <div class="fw-bold">Foto:</div>
        <?php if ($usuario->getImgPerfil()): ?>
            <img src="<?= URL_ARQUIVOS . '/' . $usuario->getImgPerfil() ?>"
                height="200px">
        <?php else: ?>
            <img src="<?= URL_BASE ?>/img/perfil_nulo.jpg"
                height="200px">
        <?php endif; ?>
    </div>

</div>

<div class="row mt-5">

    <div class="col-6">
        <form action="perfil.php" enctype="multipart/form-data" method="POST">
            <div class="mb-3">
                <label for="foto" class="form-label"> Foto de perfil: </label>
                <input id="foto" type="file" name="foto" id="" class="form-control" accept="image/*">
                <div class="col-12 mt-4">
                    <?php if ($msgSucesso): ?>
                        <div class="alert alert-success">
                            <?= $msgSucesso ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <button class="btn btn-success">
                    Gravar
                </button>
            </div>

        </form>
    </div>

    <div class="col-6">
        <?php if ($msgErro): ?>
            <div class="alert alert-danger">
                <?= $msgErro ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php
require_once(__DIR__ . "/../include/footer.php");
?>