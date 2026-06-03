<?php function sendMessage($title,$message,$player_id,$player_idq,$image) {

    $content      = array(

        "en" => $message,

    );

    $headings = array(

        'en' => $title

    );

    $fields = array(
        'app_id' => '2138d25e-6ca4-4403-8e34-3caa87649657',
        'include_player_ids' => array($player_id,$player_idq),
        'data' => array( 'foo' => 'bar' ),
        'contents' => $content,
        'headings' => $headings,
        "web_url" => "https://howi.in",
        "chrome_web_image" => $image
    );

    $fields = json_encode( $fields );

    $ch = curl_init();
    curl_setopt( $ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications' );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json; charset=utf-8' ) );
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, TRUE );
    curl_setopt( $ch, CURLOPT_HEADER, FALSE );
    curl_setopt( $ch, CURLOPT_POST, TRUE );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $fields );
    curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, FALSE );

    $response = curl_exec( $ch );
    echo $response;
    curl_close( $ch );

    
}

sendMessage("prueba jose","jejejejje","36a13d2e-934f-11ec-ab8a-d270bdff1a33","f5831cc6-934a-11ec-af13-12dee61d4bb1","https://superaswan.com/push/prueba.jpg");
?>