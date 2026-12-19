<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $items = AuditLog::with('user')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('label', 'like', "%$v%")->orWhere('model', 'like', "%$v%")))
            ->when($request->action, fn ($q, $v) => $q->where('action', $v))
            ->latest()->paginate(25)->withQueryString();

        return view('audit.index', compact('items'));
    }
}
