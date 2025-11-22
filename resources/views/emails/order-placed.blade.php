<h2>Merci pour votre commande {{ $order->name }} !</h2>
<p>Code : <b>{{ $order->code }}</b></p>
<p>Total : <b>{{ number_format($order->total,0,',',' ') }} {{ $order->currency }}</b></p>
<p>Nous vous tiendrons informé de la préparation et de la livraison.</p>
