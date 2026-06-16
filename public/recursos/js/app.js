console.log("Sistema Trueque Servicios cargado correctamente.");
function abrirImagen(src) {
    document.getElementById("modalImagen").style.display = "flex";
    document.getElementById("imagenAmpliada").src = src;
}

function cerrarImagen() {
    document.getElementById("modalImagen").style.display = "none";
}