<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashRequest;
use App\Models\Vault;
use App\Models\Purpose;
use App\Models\VaultMovement;

class CashRequestController extends Controller
{
    public function index()
    {
        $requests = CashRequest::with(['requesterUser', 'requesterVault', 'purpose'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('cash-requests.index', compact('requests'));
    }

    public function create()
    {
        $vaults = Vault::where('is_active', true)
                       ->where('vault_type', 'SUB')
                       ->get();
        $purposes = Purpose::all();

        return view('cash-requests.create', compact('vaults', 'purposes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_vault_id' => 'required|exists:vaults,vault_id',
            'amount_cents' => 'required|integer|min:1',
            'amount_in_words' => 'required|string|max:255',
            'purpose_code' => 'nullable|exists:purposes,purpose_code',
            'purpose_text' => 'nullable|string|max:255',
        ]);

        $validated['requester_user_id'] = auth()->id();
        $validated['status'] = 'PENDING';

        $cashRequest = CashRequest::create($validated);

        return redirect()->route('cash-requests.show', $cashRequest)
                        ->with('success', 'Cash request created successfully.');
    }

    public function show(CashRequest $cashRequest)
    {
        $cashRequest->load(['requesterUser', 'requesterVault', 'purpose', 'denominations']);
        return view('cash-requests.show', compact('cashRequest'));
    }

    public function approve($id, Request $request)
    {
        $cashRequest = CashRequest::findOrFail($id);
        
        if (!$cashRequest->isPending()) {
            return back()->withErrors(['status' => 'Request is not pending.']);
        }

        $cashRequest->approve(auth()->id(), $request->notes);

        // Create corresponding vault movement
        $mainVault = Vault::where('vault_type', 'MAIN')->first();
        
        VaultMovement::create([
            'type' => 'WITHDRAWAL',
            'from_vault_id' => $mainVault->vault_id,
            'to_vault_id' => $cashRequest->requester_vault_id,
            'request_id' => $cashRequest->request_id,
            'amount_cents' => $cashRequest->amount_cents,
            'amount_in_words' => $cashRequest->amount_in_words,
            'purpose_code' => $cashRequest->purpose_code,
            'purpose_text' => $cashRequest->purpose_text,
            'status' => 'DRAFT',
            'created_by_user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Request approved successfully.');
    }

    public function reject($id, Request $request)
    {
        $cashRequest = CashRequest::findOrFail($id);
        
        if (!$cashRequest->isPending()) {
            return back()->withErrors(['status' => 'Request is not pending.']);
        }

        $cashRequest->reject(auth()->id(), $request->notes);

        return back()->with('success', 'Request rejected.');
    }
}