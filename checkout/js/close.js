function cerra_session() {
    var nombre_cliente = localStorage.getItem('user_cliente');
    if (nombre_cliente == null) {
        localStorage.removeItem('user_cliente');
    }
    localStorage.setItem('user_cliente', '');
  
    var id_cliente = localStorage.getItem('user_id_cliente');
    if (id_cliente == null) {
        localStorage.removeItem('user_id_cliente');
    }
    localStorage.setItem('user_id_cliente', 0);

    localStorage.clear();
    console.log("cerrado checkout");
  
    // window.location.href = "./index.php";
    cerrarSesion();
}