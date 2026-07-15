<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        // Text Search Filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('details', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($userQuery) use ($request) {
                      $userQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Module Dropdown Filter
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Action Matrix Type Filter
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->latest()->paginate(15);

        return view('reports.index', compact('logs'));
    }
}