<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityController extends Controller
{
    public function index()
    {
        return view('activity.index', ['logs' => ActivityLog::orderByDesc('id')->limit(200)->get()]);
    }
}
