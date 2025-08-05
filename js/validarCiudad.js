document.getElementById("ciudad").addEventListener("change", function(){
    let ciudadOtro = document.getElementById("ciudad_otro");
    ciudadOtro.disabled = this.value != "Otra" || this.value === "";
    
    if (ciudadOtro.disabled) {
        ciudadOtro.value = "";
    }
});

function mostrarFormulario(){
    document.getElementById("formReserva").style.display = "block";
}