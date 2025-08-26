<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vault extends Model
{
    use HasFactory;

    protected $primaryKey = 'vault_id';
    
    protected $fillable = [
        'vault_name',
        'vault_type', 
        'current_balance_cents',
        'is_active',
    ];

    protected $casts = [
        'current_balance_cents' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function cashRequests()
    {
        return $this->hasMany(CashRequest::class, 'requester_vault_id');
    }

    public function fromMovements()
    {
        return $this->hasMany(VaultMovement::class, 'from_vault_id');
    }

    public function toMovements()
    {
        return $this->hasMany(VaultMovement::class, 'to_vault_id');
    }

    public function getCurrentBalanceAttribute()
    {
        return $this->current_balance_cents / 100;
    }

    public function setCurrentBalanceAttribute($value)
    {
        $this->current_balance_cents = $value * 100;
    }

    public function isMainVault()
    {
        return $this->vault_type === 'MAIN';
    }

    public function isSubVault()
    {
        return $this->vault_type === 'SUB';
    }

    public function canWithdraw($amountCents)
    {
        return $this->current_balance_cents >= $amountCents;
    }

    public function updateBalance($amountCents, $operation = 'add')
    {
        if ($operation === 'subtract') {
            $this->current_balance_cents -= $amountCents;
        } else {
            $this->current_balance_cents += $amountCents;
        }
        
        $this->save();
    }
}