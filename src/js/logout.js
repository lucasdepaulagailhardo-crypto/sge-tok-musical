function confirmarSaida() {
    const confirmou = confirm("Tem certeza que deseja sair da conta?");

    if (confirmou) {
        return true; 
    } else {
        return false; 
    }
}