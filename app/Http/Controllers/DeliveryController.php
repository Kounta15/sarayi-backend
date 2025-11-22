<?php
namespace App\Http\Controllers;

use App\Http\Requests\Delivery\AssignDeliveryRequest;
use App\Models\{Order, Delivery, DeliveryAgent};
use App\Domains\Delivery\Enums\DeliveryStatus;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function assign(AssignDeliveryRequest $req, Order $order)
    {
        $delivery = Delivery::updateOrCreate(
            ['order_id'=>$order->id],
            [
                'delivery_agent_id'=>$req->delivery_agent_id,
                'status'=>DeliveryStatus::ASSIGNED,
                'eta'=>$req->eta
            ]
        );
        return $delivery->load('agent','order');
    }

    public function updateStatus(Request $r, Delivery $delivery)
    {
        $this->middleware(['auth:sanctum','role:ADMIN|MANAGER|LIVREUR']);

        $status = $r->validate([
            'status' => 'required|in:assigned,picking,in_transit,delivered,canceled'
        ])['status'];

        $delivery->status = $status;
        if($status==='picking') $delivery->picked_at = now();
        if($status==='delivered') $delivery->delivered_at = now();
        $delivery->save();

        return $delivery->fresh();
    }
}
