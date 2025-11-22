<?php
namespace App\Http\Requests\Delivery;
use Illuminate\Foundation\Http\FormRequest;

class AssignDeliveryRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->hasAnyRole(['ADMIN','MANAGER']); }
    public function rules(): array {
        return [
            'delivery_agent_id' => ['required','exists:delivery_agents,id'],
            'eta' => ['nullable','date']
        ];
    }
}
