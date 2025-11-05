
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
 

$client_id="SU2509301310354621358867";
$client_version=1;
$client_secret="0ec7b69c-e8c9-48df-8a05-74c17c89e1fe";
$grant_type="client_credentials";
    
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.phonepe.com/apis/pg/checkout/v1/oauth/token',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => 'client_id='.$client_id.'&client_version='.$client_version.'&client_secret='.$client_secret.'&grant_type='.$grant_type,
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/x-www-form-urlencoded'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$getToken=json_decode($response, true) ;

//echo $getToken['access_token'];
if(isset($getToken['access_token']) && $getToken['access_token'] !=''){
    $accessToken=$getToken['access_token'];
    $expires_at=$getToken['expires_at'];
// Save this details in the database to use access token and check expiry

}else{
    $accessToken='';
    $expires_at='';
}

?>
