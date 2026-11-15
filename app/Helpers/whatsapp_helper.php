<?php
if (!function_exists('curl_wa')) {
    function curl_wa(array $CURLOPT_POSTFIELDS, string $end_point, string $request = 'POST')
    {
        $curl = curl_init();
        $token = 'qC3KG8fqWa74AtDGc7hM';

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/' . $end_point, #send
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $request,
            CURLOPT_POSTFIELDS => $CURLOPT_POSTFIELDS,
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
        }
        curl_close($curl);

        if (isset($error_msg)) {
            echo $error_msg;
        }
        return json_decode($response, 1);
    }
}
