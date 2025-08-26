<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VaultMovement;
use App\Models\Vault;
use App\Models\Purpose;

class VaultMovementController extends Controller
{
    public function index()
    {
        $movements = VaultMovement::with(['fromVault', 'toVault', 'createdByUser'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('vault-movements.index', compact('movements'));
    }

    public function create()
    {
        $vaults = Vault::where('is_active', true)->get();
        $purposes = Purpose::all();

        return view('vault-movements.create', compact('vaults', 'purposes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:WITHDRAWAL,HANDOVER',
            'from_vault_id' => 'required|exists:vaults,vault_id',
            'to_vault_id' => 'required|exists:vaults,vault_id|different:from_vault_id',
            'amount_cents' => 'required|integer|min:1',
            'amount_in_words' => 'required|string|max:255',
            'purpose_code' => 'nullable|exists:purposes,purpose_code',
            'purpose_text' => 'nullable|string|max:255',
        ]);

        $validated['created_by_user_id'] = auth()->id();
        $validated['status'] = 'DRAFT';

        $movement = VaultMovement::create($validated);

        return redirect()->route('vault-movements.show', $movement)
                        ->with('success', 'Vault movement created successfully.');
    }

    public function show(VaultMovement $vaultMovement)
    {
        $vaultMovement->load(['fromVault', 'toVault', 'createdByUser', 'denominations']);
        return view('vault-movements.show', compact('vaultMovement'));
    }

    public function postMovement($id, Request $request)
    {
        $movement = VaultMovement::findOrFail($id);
        
        if (!$movement->isDraft()) {
            return back()->withErrors(['status' => 'Movement is not in draft status.']);
        }

        $fromVault = $movement->fromVault;
        if (!$fromVault->canWithdraw($movement->amount_cents)) {
            return back()->withErrors(['balance' => 'Insufficient balance in source vault.']);
        }

        $movement->postMovement(auth()->id(), $request->received_by_user_id);

        return back()->with('success', 'Movement posted successfully.');
    }
}