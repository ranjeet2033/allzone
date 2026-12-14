<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\SellerType;
use App\Models\Seller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateSellerRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Seller|null $seller */
        $seller = $this->route('seller');

        return $seller !== null && ($this->user()?->can('update', $seller) ?? false);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('pan')) {
            $this->merge(['pan' => strtoupper(trim((string) $this->pan))]);
        }

        if ($this->filled('gstin')) {
            $this->merge(['gstin' => strtoupper(trim((string) $this->gstin))]);
        }

        if ($this->filled('ifsc')) {
            $this->merge(['ifsc' => strtoupper(trim((string) $this->ifsc))]);
        }
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Seller $seller */
        $seller = $this->route('seller');
        $userId = $seller->user_id;

        return [
            'business_name' => ['required', 'string', 'max:255'],
            'legal_name' => ['required', 'string', 'max:255'],
            'seller_type' => ['required', new Enum(SellerType::class)],
            'category_focus' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($userId)],
            'pan' => ['nullable', 'string', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['nullable', 'string', 'max:255'],
            'account_no' => ['nullable', 'string', 'max:30'],
            'ifsc' => ['nullable', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'store_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'regex:/^[1-9][0-9]{5}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'pan.regex' => 'The PAN format must be valid (e.g. ABCDE1234F).',
            'gstin.regex' => 'The GSTIN format must be valid (e.g. 29ABCDE1234F1Z5).',
            'ifsc.regex' => 'The IFSC code must be 11 characters (e.g. HDFC0001234).',
            'pincode.regex' => 'The Pincode must be a valid 6-digit Indian postal code.',
        ];
    }
}
