<?php

namespace App\Common\Requests;

use App\Common\Support\ResponseUtil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;

class APIRequest extends FormRequest
{
    /**
     * Build the failed validation JSON structure shared by all API requests.
     */
    public function response(array $errors)
    {
        $messages = implode(' ', Arr::flatten($errors));

        return response()->json(
            ResponseUtil::makeError($messages),
            Response::HTTP_BAD_REQUEST
        );
    }
}
