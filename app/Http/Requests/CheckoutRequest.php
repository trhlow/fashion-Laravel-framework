<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'receiver_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^0\d{9}$/'],
            'address_line' => ['required', 'string', 'max:255'],
            'ward' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in([Order::METHOD_COD, Order::METHOD_ONLINE])],
            'note' => ['nullable', 'string', 'max:500'],
            'checkout_token' => ['required', 'string', 'max:64'],
            // Tổng tiền khách đang thấy, chỉ để so sánh; tiền của đơn luôn tính lại từ CSDL.
            'expected_total' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_name.required' => 'Vui lòng nhập họ tên người nhận.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.',
            'address_line.required' => 'Vui lòng nhập số nhà, tên đường.',
            'ward.required' => 'Vui lòng nhập phường, xã.',
            'province.required' => 'Vui lòng nhập tỉnh, thành phố.',
            'payment_method.*' => 'Phương thức thanh toán không hợp lệ.',
            'checkout_token.*' => 'Phiên thanh toán không hợp lệ. Vui lòng tải lại trang.',
            'expected_total.*' => 'Tổng tiền không hợp lệ. Vui lòng tải lại trang.',
            'max' => 'Nội dung không được dài quá :max ký tự.',
        ];
    }
}
