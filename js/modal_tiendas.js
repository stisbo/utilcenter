$(document).ready(function () {
    checkAndShowStoreModal();
});

function checkAndShowStoreModal() {
    var userId = localStorage.getItem('user_id_cliente');
    
    // We check if logged in AND if the store is NOT selected in localStorage.
    // This allows the modal to show if the user cleared their cache, even if the session is active.
    var selectedStore = localStorage.getItem('selected_store');

    if (userId && userId != "0" && !selectedStore) {
        // Fetch stores
        $.ajax({
            url: 'php/obtener_tiendas_modal.php', // Relative to index.php
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                // The server now returns status: false if the session is already set.
                if (response.status) {
                    showStoreModal(response.html);
                }
            },
            error: function (error) {
                console.error("Error fetching stores:", error);
            }
        });
    }
}

function showStoreModal(contentHtml) {
    // Remove existing modal if any
    $('#storeSelectionModal').remove();

    var modalHtml = `
    <div class="modal fade" id="storeSelectionModal" tabindex="-1" role="dialog" aria-labelledby="storeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-body p-0">
            <div class="text-center pt-4 pb-2">
                <h5 class="w-100" style="font-weight: 700; color: #333; font-size: 1.1rem;">📍 Selecciona tu sucursal de preferencia</h5>
            </div>
            <div style="height: 300px; overflow-y: auto; padding: 0 15px 15px 15px;">
                ${contentHtml}
            </div>
          </div>
        </div>
      </div>
    </div>
    `;

    $('body').append(modalHtml);
    $('#storeSelectionModal').modal('show');
}

function selectStore(storeId, storeName, storeAddress) {
    // Keep localStorage update as requested for client-side reference
    localStorage.setItem('selected_store', JSON.stringify({ id: storeId, name: storeName, address: storeAddress }));
    
    // Send to server to save in session
    $.ajax({
        url: 'php/guardar_tienda_sesion.php',
        type: 'POST',
        data: {
            idTienda: storeId,
            tiendaNombre: storeName,
            direccion: storeAddress
        },
        dataType: 'json',
        success: function(response) {
             if(response.status) {
                 $('#storeSelectionModal').modal('hide');
                 console.log("Store selected and saved in session:", storeName);
                 location.reload();
             } else {
                 console.error("Failed to save store in session");
                 // Implement error handling if needed, maybe don't close modal?
                 // For now, let's close it to avoid getting stuck, or alert user.
                 alert("Error al guardar la tienda. Por favor intente de nuevo.");
             }
        },
        error: function(err) {
            console.error("Error connecting to server:", err);
            alert("Error de conexión.");
        }
    });
}
