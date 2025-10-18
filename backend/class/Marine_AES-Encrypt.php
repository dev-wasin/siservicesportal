<?php 
class marine_encrypt
{
  /** @var string $key Hex encoded binary key for encryption and decryption */
  public $key = '';
  /** @var string $encrypt_method Method to use for encryption */
  public  $encrypt_method = 'AES-256-CBC';
  //public $iv = chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);

  function __construct ( $encryption_key = false )
  {
    if ( $key = hex2bin ( $encryption_key ) )
    {
      $this->key = $key;
    }
    else
    {
      echo "Key in construct does not appear to be HEX-encoded...";
    }
  }
  public function encrypt ( $string )
  {

    $key = substr(hash('sha256', $string, true), 0, 32);
    $iv = chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);

    //$encrypted = base64_encode(openssl_encrypt($this->key, $method, $key, OPENSSL_RAW_DATA, $iv));
    
   // $new_iv = bin2hex ( random_bytes ( openssl_cipher_iv_length ( $this->encrypt_method ) ) );
    if ( $encrypted = base64_encode(openssl_encrypt($this->key, $this->encrypt_method, $key, OPENSSL_RAW_DATA, $iv)))
    {
      return $encrypted;
    }
    else
    {
      return false;
    }
  }
  public function decrypt ( $string )
  {
    $key = substr(hash('sha256', $string, true), 0, 32);
    $iv = chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);
    if ($decrypted = openssl_decrypt(base64_decode($string), $method, $key, OPENSSL_RAW_DATA, $iv))
    {
      return $decrypted;
    }
    else
    {
      return false;
    }
  }

}
?>