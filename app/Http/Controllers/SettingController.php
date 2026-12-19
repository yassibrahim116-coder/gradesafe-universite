<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const KEYS = [
        'university_name', 'university_short', 'academic_year', 'address', 'phone', 'email', 'city',
        'director_title', 'director_name', 'registrar_title', 'registrar_name',
    ];

    public function edit()
    {
        $values = [];
        foreach (self::KEYS as $k) {
            $values[$k] = setting($k);
        }

        return view('settings.edit', compact('values'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'university_name' => ['required', 'string', 'max:190'],
            'university_short' => ['required', 'string', 'max:30'],
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'address' => ['nullable', 'string', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:190'],
            'city' => ['required', 'string', 'max:80'],
            'director_title' => ['nullable', 'string', 'max:80'],
            'director_name' => ['nullable', 'string', 'max:120'],
            'registrar_title' => ['nullable', 'string', 'max:80'],
            'registrar_name' => ['nullable', 'string', 'max:120'],
        ]);
        foreach ($data as $k => $v) {
            Setting::write($k, $v);
        }

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
