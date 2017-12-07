<?php
	namespace App\Traits;

	use Illuminate\Http\Request;
	use ReCaptcha\ReCaptcha;
	trait CaptchaTrait 
	{
		public function captchaCheck()
	    {
	    	$request = new Request();

	        $response = $request->input('g-recaptcha-response');
	        /*$remoteip = $_SERVER['REMOTE_ADDR'];
	        $secret   = env('RECAPTCHA_SECRET');

	        $recaptcha = new ReCaptcha($secret);
	        $resp = $recaptcha->verify($response, $remoteip);
	        if ($resp->isSuccess()) {
	            return 1;
	        } else {
	            return 0;
	        }*/
	        return 1;

	    }
	}


?> 	