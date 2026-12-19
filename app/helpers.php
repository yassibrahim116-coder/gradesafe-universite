<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::read($key, $default);
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return config('university.roles.'.$role, (string) $role);
    }
}

if (! function_exists('fmt_note')) {
    function fmt_note(mixed $value): string
    {
        return $value === null || $value === '' ? '—' : number_format((float) $value, 2, ',', ' ');
    }
}
