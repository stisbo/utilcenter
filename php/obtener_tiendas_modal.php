<?php
session_start();
include_once "../conexion.php";



$sql = "SELECT * FROM tblTiendas WHERE idTienda IN (
    SELECT vd.idTienda FROM tblVariablesDetalle vd WHERE vd.facturar = 'SI' AND GETDATE() BETWEEN vd.fechaInicial AND vd.fechalimiteEmision
)";
$stmt = sqlsrv_query($con, $sql);
$html = '';
if (sqlsrv_has_rows($stmt)) {
    $html .= '<style>
        .store-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: block;
        }
        .store-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            border-color: #FCE300;
        }
        .store-title {
            font-weight: 700;
            font-size: 1rem;
            color: #222;
            margin-bottom: 4px;
        }
        .store-address {
            color: #666;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
        }
        .store-address i {
            margin-right: 6px;
            color: #999; 
            font-size: 1rem;
        }
    </style>';
    
    $html .= '<div class="store-list-container" style="padding: 10px;">';
    while ($tienda = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $direccion = $tienda['direccion'];
        $nombre = $tienda['tienda']; 
        
        $html .= '<a href="javascript:void(0);" class="store-card" onclick="selectStore('.$tienda['idTienda'].', \'' . addslashes($nombre) . '\', \'' . addslashes($direccion) . '\')">';
        $html .= '<div class="store-title">' . $nombre . '</div>';
        $html .= '<div class="store-address"><i class="fa fa-map-marker"></i> ' . $direccion . '</div>';
        $html .= '</a>';
    }
    $html .= '</div>';
} else {
    $html .= '<div class="text-center p-4"><p>No se encontraron tiendas disponibles.</p></div>';
}

echo json_encode(array('status' => true, 'html' => $html));
?>
