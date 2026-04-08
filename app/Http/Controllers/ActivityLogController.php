<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index()
    {
        $logs = ActivityLog::with('user')->latest('created_at')->paginate(30);
        return view('logs.index', compact('logs'));
    }

    /**
     * Display a listing of the activity logs as JSON (API).
     */
    public function apiIndex(Request $request)
    {
        $query = ActivityLog::with('user')->latest('created_at');

        $role = $request->get('user_role');
        if ($role === 'admin') {
            $query->whereHas('user', function ($query) {
                $query->where('role', 'admin');
            });
        } elseif ($role === 'staff') {
            $query->whereHas('user', function ($query) {
                $query->where('role', 'staff');
            });
        }

        $logs = $query->get();
        
        if ($request->wantsJson()) {
            return response()->json($logs);
        }
        
        // Paginate for web view
        $logs = ActivityLog::with('user')->latest('created_at')->paginate(30);
        return view('logs.index', compact('logs'));
    }
}
