<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $drivers = DB::table('delivery_people')
            ->when($q, fn($qr) =>
                $qr->where(function($w) use ($q) {
                    $w->where('name', 'like', "%$q%")
                      ->orWhere('phone', 'like', "%$q%");
                })
            )
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.livreurs.index', compact('drivers','q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'phone'   => 'nullable|string|max:60',
            'vehicle' => 'nullable|string|max:80',
        ]);

        DB::table('delivery_people')->insert([
            'id'         => (string) Str::uuid(),
            'name'       => $data['name'],
            'phone'      => $data['phone'] ?? null,
            'vehicle'    => $data['vehicle'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('ok','Livreur ajouté.');
    }

    public function destroy(string $id)
    {
        DB::table('delivery_people')->where('id',$id)->delete();
        return back()->with('ok','Livreur supprimé.');
    }
}
