function toggleSenha(idCampo, icone){
    const campo = document.getElementById(idCampo);

    if (campo.type === "password") {
        campo.type = "text";
        icone.textContent = "visibility";
    }
    else {
        campo.type = "password";
        icone.textContent = "visibility_off";
    }
}