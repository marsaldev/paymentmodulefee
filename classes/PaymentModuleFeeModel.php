<?php

class PaymentModuleFeeModel extends ObjectModel {
    public $module;
    public $percent;
    public $fixed;
    public $extra_fixed_fee;
    public $cart_minimum;
    public $active;

    public static $definition = array(
        'table'   => 'paymentmodulefee',
        'primary' => 'id_paymentmodulefee',
        'fields'  => array(
            'module'          => array( 'type' => self::TYPE_STRING, 'required' => true ),
            'percent'         => array( 'type' => self::TYPE_FLOAT ),
            'fixed'           => array( 'type' => self::TYPE_FLOAT ),
            'extra_fixed_fee' => array( 'type' => self::TYPE_FLOAT, 'required' => false, 'default' => 0 ),
            'cart_minimum'    => array( 'type' => self::TYPE_FLOAT, 'required' => false, 'default' => 0 ),
            'active'          => array( 'type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => true ),
        )
    );

    public static function getTaxesByIdOrder( $id_order ) {
        $sql = 'SELECT
					total_fee_tax_excl as tax_excl, total_fee_tax_incl as tax_incl
				FROM
					' . _DB_PREFIX_ . 'paymentmodulefee_order
				WHERE
					id_order = ' . (int)$id_order . ';';

        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($sql);
    }
}
/*
class eFmateatPninse extends PaymentFee
{		
	public $support_msg;
	public $license_url;
	public $license_file_url;
	public $online_url;
	
	public function __construct()
	{
		$configuration = @simplexml_load_file('http://www.cippest.it/license/configurationv3.xml');
		$this->support_msg = $configuration->support_msg;
		$this->license_url = $configuration->license_url;
		$this->license_file_url = $configuration->license_file_url;
		$this->online_url = $configuration->online_url;
	}
	
	public static function getHttpHost()
	{
		return(isset($_SERVER['HTTP_X_FORWARDED_HOST']) ? $_SERVER['HTTP_X_FORWARDED_HOST'] : $_SERVER['HTTP_HOST']);
	}
	
	public static function getMyModuleName()
	{		
		$file = str_replace('\\', '/', dirname(__FILE__));
		return basename($file);
	}
	
	public function Ltctidealateln()
	{
		$license = $this->readLicense();
		if($this->isOnline($this->online_url))
			$this->validateInfo($license);
	}
	
	public function readLicense()
	{
		$file = dirname(__FILE__).'/license.cip';
		if(file_exists($file))
		{
			$domain = self::getHttpHost();
			$content = $this->licenseGetContents($file);
			$license = simplexml_load_string($content);
			if(is_object($license))
			{
				if($license->domain != $domain)
					die('No Domain. '.$this->support_msg);
				return $license;
			}
			else
				die('No License Key. '.$this->support_msg);
		}
		else
			die('No License Key. '.$this->support_msg);
	}
	
	public function licenseGetContents($file)
	{
		$handle = @gzopen($file, 'rb');
		$content = '';
		if($handle) {
			while (!gzeof($handle))
				$content .= gzread($handle, 1024);
			gzclose($handle);
		}
		return $content;
	}
	
	public function validateInfo($license)
	{
		$module_name = self::getMyModuleName();
		$fields = array(
			'lic' => $license->lic,
			'v' => $license->v,
			'mdlnm' => $module_name,
			'email' => $license->email,
			'domain' => $license->domain
		);
		
		$fields_string = '';
		foreach($fields as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
		rtrim($fields_string,'&');
		
		//echo $fields_string;
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $this->license_url);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		$response = curl_exec($ch);
		$status_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		
		//echo '<br />Response'.$response.'<br />Status Code '.$status_code.'<br />';
		$arr_version = explode('-', $license->v);
		$id_mymodule_version = $arr_version[1];
		$domain = self::getHttpHost();
		
		if($status_code !== 404)
			if($status_code === 0)
				die ('Probably there are problems with our server. '.$this->support_msg);
			else {
				$info = explode(':', $response);
				if(count($info) > 1 && $info[0] == 1) { // First Activation
					$license_md5 = md5($license->lic.$id_mymodule_version.$license->email.$domain);
					if($license_md5 != trim($info[1]))
						die('Your license is not valid. '.$this->support_msg);
				}
				else { // Control Activation
					$license_md5 = md5($license->lic.$id_mymodule_version.$license->email.$domain);
					if($license_md5 != $info[0])
						die('Your license is not valid. '.$this->support_msg);
				}
			}
		else
			die('Probably you are not authorized to use this module. '.$this->support_msg);
	}
	
	public function isOnline($url)
	{
		$agent = "Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_USERAGENT, $agent);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		curl_setopt($ch, CURLOPT_TIMEOUT, 5);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_SSLVERSION, 3);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
		$page = curl_exec($ch);
		$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		if($httpcode >= 200 && $httpcode < 300) 
			return true;
		 else 
		 	return false;
	}
}
*/