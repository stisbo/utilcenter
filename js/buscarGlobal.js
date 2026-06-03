// Buscador global excepto para shop-grid.php
$("#formBuscador").submit(function(e){
  e.preventDefault();
  if($("#search").val() != ''){
    window.location.href = "./shop-grid.php?s=" + $("#search").val();
  }
})