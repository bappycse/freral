<?php

namespace App\Http\Requests\Sales;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductReturnRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Add policy check if needed
    }

    public function rules()
    {
        return [
            'product_id' => 'required|array',
            'product_id.*' => 'required|numeric',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',
            'price' => 'required|array',
            'price.*' => 'required|numeric|min:0',
            'return_date' => 'required|date',
            'biller_id' => 'required|numeric',
        ];
    }
}
