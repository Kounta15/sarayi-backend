<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function edit()
    {
        $pairs = DB::table('settings')->pluck('value','key')->toArray();
        $settings = array_merge([
            'restaurant_name' => 'ISI-FOOD',
            'phone'           => '',
            'email'           => '',
            'address'         => '',
            'opening_hours'   => '11h–23h',
        ], $pairs);

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'restaurant_name' => 'required|string|max:120',
            'phone'           => 'nullable|string|max:60',
            'email'           => 'nullable|email|max:120',
            'address'         => 'nullable|string|max:255',
            'opening_hours'   => 'nullable|string|max:120',
        ]);

        $rows = [];
        foreach ($data as $k => $v) {
            $rows[] = ['key'=>$k, 'value'=>$v, 'updated_at'=>now(), 'created_at'=>now()];
        }
        DB::table('settings')->upsert($rows, ['key'], ['value','updated_at']);

        return back()->with('ok','Paramètres enregistrés.');
    }
}
