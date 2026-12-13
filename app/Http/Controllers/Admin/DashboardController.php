<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the super admin dashboard.
     *
     * Products, orders and revenue figures are placeholders for now;
     * they will be wired to real data when those modules are built.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => 'Total Users',
                    'value' => (string) User::count(),
                    'note' => 'Registered accounts',
                ],
                [
                    'label' => 'Products',
                    'value' => '—',
                    'note' => 'Coming soon',
                ],
                [
                    'label' => 'Orders',
                    'value' => '—',
                    'note' => 'Coming soon',
                ],
                [
                    'label' => 'Revenue',
                    'value' => '—',
                    'note' => 'Coming soon',
                ],
            ],
        ]);
    }
}
