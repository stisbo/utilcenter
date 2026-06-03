$(document).ready(function() {
    version_pc = 0;
          var storage;
          try {
              if (localStorage.getItem) {
                console.log('versionamiento del sistema');
                var version_pc = localStorage.getItem('versionamiento');
                if (version_pc == null) {
                    version_pc = 0;
                }
                version_pc = Math.round((version_pc)*100)/100;
              }
          } catch(e) {
              storage = {};
          }

          var version = Math.round((parseFloat($('#versionamiento').val()))*100)/100;
          console.log(version,version_pc);
          if(version === version_pc){
              console.log('esta actualizado');
          }else{
            actualizar_pagina();
          }
});

function actualizar_pagina() {
    console.log('Probando actaulizaciones por ejecucion de botones.');
    var version = Math.round((parseFloat($('#versionamiento').val()))*100)/100;
    try {
        if (localStorage.getItem) {
            localStorage.removeItem('versionamiento');
            localStorage.setItem('versionamiento',version);
        }
    } catch(e) {
        storage = {};
    }
    forceReload();
}

function forceReload() {
    if (!window.fetch) return document.location.reload();
    var els = document.getElementsByTagName("*");
    for(var i = 0 ; i < els.length ; i++){
        var src = "";
        if (els[i].tagName == "A") continue;
        if (!src && els[i].src) src = els[i].getAttribute("src");
        if (!src && els[i].href) src = els[i].getAttribute("href");
        if (!src) continue;
        fetch(src, {cache: "reload"});
    }
    return document.location.reload();
}