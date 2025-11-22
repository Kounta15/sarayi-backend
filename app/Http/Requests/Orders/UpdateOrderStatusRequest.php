<?php
namespace App\Http\Requests\Orders;
use Illuminate\Foundation\Http\FormRequest;
use App\Domains\Orders\Enums\OrderStatus;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->hasAnyRole(['ADMIN','MANAGER']); }
    public function rules(): array {
        return ['status' => ['required','in:'.implode(',', array_column(OrderStatus::cases(),'value'))]];
    }
}
