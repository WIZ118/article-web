<?php

namespace App\Laravel\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\ValidationRuleParser;

class RequestManager extends FormRequest
{
    public static function textLimits(): array
    {
        $request = static::createFrom(request());
        $limits = [];

        foreach ($request->rules() as $field => $rules) {
            $rules = is_string($rules) ? explode('|', $rules) : $rules;

            foreach ($rules as $rule) {
                if (!is_string($rule)) {
                    continue;
                }

                [$name, $parameters] = ValidationRuleParser::parse($rule);
                $maximum = match ($name) {
                    'Max' => $parameters[0],
                    'Between' => $parameters[1],
                    default => null,
                };

                if ($maximum !== null) {
                    $limits[$field] = min($limits[$field] ?? PHP_INT_MAX, (int) $maximum);
                }
            }
        }

        return $limits;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Override Illuminate\Foundation\Http\FormRequest@response method
     *
     * @return Illuminate\Routing\Redirector
     */

    protected function failedValidation(Validator $validator)
    {
        session()->flash('notification-status','error');
        session()->flash('notification-msg','Some fields are missing or not accepted.');
        throw (new ValidationException($validator))
            ->errorBag($this->errorBag)
            ->redirectTo($this->getRedirectUrl());
    }

    public function response(array $errors)
    {
        if ($this->expectsJson()) {
            return response()->json($errors, 422);
        }

        session()->flash('notification-status','error');
        session()->flash('notification-msg','Some fields are missing or not accepted.');


        return $this->redirector->to($this->getRedirectUrl())
            ->withInput($this->except($this->dontFlash))
            ->withErrors($errors, $this->errorBag);
    }
}
