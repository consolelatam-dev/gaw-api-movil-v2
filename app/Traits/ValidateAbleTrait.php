<?php

namespace App\Traits;

use Illuminate\Contracts\Validation\Validator;


trait ValidateAbleTrait
{
	private $message = '';
	private $statusCode = 200;
	private $result = false;

	public function response(array $errors)
	{
		$this->message = implode(', ', $errors);
		$this->result = false;

		$response = [
			'result' => $this->result,
			'message' => $this->message
		];
		return response()->json($response, $this->statusCode);
	}


	protected function formatErrors(Validator $validator)
	{
		return $validator->errors()->all();
	}
}

