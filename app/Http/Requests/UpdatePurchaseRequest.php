<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesPurchaseLines;
use App\Models\Purchase;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePurchaseRequest extends FormRequest
{
    use ValidatesPurchaseLines;

    public function authorize(): bool
    {
        $purchase = $this->route('purchase');

        return $purchase instanceof Purchase && $this->user()?->can('update', $purchase) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $purchase = $this->route('purchase');
        $purchaseId = $purchase instanceof Purchase ? $purchase->id : null;

        return $this->purchaseLineRules($purchaseId);
    }

    public function withValidator(Validator $validator): void
    {
        $this->validatePurchaseBusinessRules($validator);
    }
}
