<?php
    include_once "conexion2.php";
    header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
    header("Access-Control-Allow-Credentials: true");
    header("Allow: GET, POST, OPTIONS, PUT, DELETE");
    header("Access-Control-Max-Age: 1785000");
    $method = $_SERVER['REQUEST_METHOD'];
    if($method == "OPTIONS") {
        die();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imagen</title>
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <script type="text/javascript" language="javascript" src="fontawesome/js/fontawesome.min.js"></script>
</head>
<body>
    <!--Aquí el video embebido de la webcam -->
    <div class="video-wrap">
    <video id="video" playsinline autoplay></video>
    </div>
    <!--El elemento canvas -->
    <div class="controller">
    <button id="snap">Capture</button>
    </div>
    <!--Botón de captura -->
    <canvas id="canvas" width="640" height="480"></canvas> 
<script src="js/jquery-3.3.1.min.js"></script>
<script>
    $(document).ready(function() {
        'use strict';

        const video = document.getElementById('video');
        const snap = document.getElementById("snap");
        const canvas = document.getElementById('canvas');
        const errorMsgElement = document.querySelector('span#errorMsg');

        const constraints = {
            audio: true,
            video: {
                width: 800, height: 600
            }
        };

        // Acceso a la webcam
        async function init() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia(constraints);
                handleSuccess(stream);
            } catch (e) {
                errorMsgElement.innerHTML = `navigator.getUserMedia error:${e.toString()}`;
            }
        }
        // Correcto!
        function handleSuccess(stream) {
            window.stream = stream;
            video.srcObject = stream;
        }
        // Load init
        init();
        // Dibuja la imagen
        var context = canvas.getContext('2d');
        snap.addEventListener("click", function() {
            context.drawImage(video, 0, 0, 640, 480);
        });
    });
</script>
<div id="fb-root"></div>

<div id="fb-customer-chat" class="fb-customerchat">
</div>

<script>
    var chatbox = document.getElementById('fb-customer-chat');
    chatbox.setAttribute("page_id", "116975230217186");
    chatbox.setAttribute("attribution", "biz_inbox");
</script>


<script>
    window.fbAsyncInit = function() {
        FB.init({
        xfbml            : true,
        version          : 'v13.0'
        });
    };

    (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/es_LA/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>
</body>
</html>