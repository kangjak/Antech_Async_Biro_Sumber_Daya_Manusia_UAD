<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = $user?->role_name ?? 'employee';

        $viewMap = [
            'admin' => 'dashboard.admin',
            'hr' => 'dashboard.hr',
            'supervisor' => 'dashboard.supervisor',
            'unit_head' => 'dashboard.unit_head',
            'employee' => 'dashboard.employee',
        ];

        $view = $viewMap[$role] ?? 'dashboard.employee';

        return view($view);
    }
}