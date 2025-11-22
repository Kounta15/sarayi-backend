<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// app/Mail/OrderConfirmed.php
class OrderConfirmed extends Mailable {
  public function __construct(public Order $order){}
  public function build(){
    return $this->subject('Confirmation commande '.$this->order->code)
      ->view('emails.order_confirmed');
  }

  
}

