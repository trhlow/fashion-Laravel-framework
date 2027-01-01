<?php

namespace App\Http\Requests;

use App\Models\Coupon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => is_string($this->code) ? Str::upper(trim($this->code)) : $this->code,
            'min_order' => $this->min_order ?? 0,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $max = 'max:4294967295'; // giới hạn của cột unsignedInteger

        return [
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons')->ignore($this->route('coupon'))],
            'type' => ['required', Rule::in([Coupon::TYPE_PERCENT, Coupon::TYPE_FIXED])],
            'value' => ['required', 'integer', 'min:1', $this->type === Coupon::TYPE_PERCENT ? 'max:100' : $max],
            'min_order' => ['required', 'integer', 'min:0', $max],
            'usage_limit' => ['nullable', 'integer', 'min:1', $max],
            // Cột timestamp của MySQL chỉ lưu được tới đầu năm 2038.
            'starts_at' => ['nullable', 'date', 'after:2000-01-01', 'before:2038-01-01'],
            'expires_at' => ['nullable', 'date', 'after:'.($this->filled('starts_at') ? 'starts_at' : '2000-01-01'), 'before:2038-01-01'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Vui lòng nhập mã.',
            'code.regex' => 'Mã chỉ gồm chữ không dấu, số, dấu gạch ngang và gạch dưới.',
            'code.unique' => 'Mã này đã tồn tại.',
            'code.*' => 'Mã không hợp lệ.',
            'type.*' => 'Loại giảm giá không hợp lệ.',
            'value.max' => 'Mức giảm không được lớn hơn :max.',
            'value.*' => 'Mức giảm phải là số nguyên lớn hơn 0.',
            'min_order.*' => 'Đơn tối thiểu phải là số nguyên không âm.',
            'usage_limit.*' => 'Số lượt dùng phải là số nguyên lớn hơn 0, hoặc để trống.',
            'starts_at.*' => 'Thời gian bắt đầu không hợp lệ.',
            'expires_at.after' => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
            'expires_at.*' => 'Thời gian kết thúc không hợp lệ.',
        ];
    }
}
