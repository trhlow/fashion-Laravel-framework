<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
            'cancel_reason' => ['nullable', 'required_if:status,'.Order::STATUS_CANCELLED, 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.*' => 'Trạng thái không hợp lệ.',
            'cancel_reason.required_if' => 'Vui lòng nhập lý do hủy.',
            'cancel_reason.max' => 'Lý do hủy không được dài quá :max ký tự.',
        ];
    }
}
