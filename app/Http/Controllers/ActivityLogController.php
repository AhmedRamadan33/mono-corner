<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = AuditTrail::with('user')->latest()->paginate(20);
        return view('activity_log.index', compact('logs'));
    }
}
