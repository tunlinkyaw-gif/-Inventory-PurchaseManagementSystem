<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesPurchaseLines;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    use ValidatesPurchaseLines;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->purchaseLineRules();
    }

    public function withValidator(Validator $validator): void
    {
        $this->validatePurchaseBusinessRules($validator);
    }
}
