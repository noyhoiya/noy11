<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vault;
use App\Models\CashRequest;
use App\Models\VaultMovement;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vaults' => Vault::where('is_active', true)->count(),
            'pending_requests' => CashRequest::where('status', 'PENDING')->count(),
            'recent_movements' => VaultMovement::where('status', 'POSTED')->count(),
            'active_users' => User::where('is_active', true)->count(),
        ];

        $recentRequests = CashRequest::with(['requesterUser', 'requesterVault'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentMovements = VaultMovement::with(['fromVault', 'toVault', 'createdByUser'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRequests', 'recentMovements'));
    }

    public function reports()
    {
        return view('reports');
    }

    public function cashFlowReport(Request $request)
    {
        $period = $request->get('period', '7days');
        
        // Implementation for cash flow report data
        $movements = VaultMovement::where('status', 'POSTED')
            ->when($period === '7days', function ($query) {
                return $query->where('created_at', '>=', now()->subDays(7));
            })
            ->when($period === '30days', function ($query) {
                return $query->where('created_at', '>=', now()->subDays(30));
            })
            ->get();

        return response()->json($movements);
    }
}