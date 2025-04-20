<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

use Carbon\Carbon;

class User extends Authenticatable
{
    use HasUuids, HasFactory, HasApiTokens, Notifiable, SoftDeletes;

    public $incrementing = false;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password'
    ];

    protected $hidden = [
        'email_verified_at',
        'password',
        'remember_token',
        'api_token',
        'created_at',
        'deleted_at',
        'updated_at'
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function findForPassport($identifier)
    {
        return $this->where('username', $identifier)->first();
    }

    public function hasRole($role)
    {
        foreach ($this->roles as $user_role) {
            if (strtolower($user_role->name) === strtolower($role)) {
                return true;
            }
        }
        return false;
    }

    public function latestTransaction()
    {
        $latest = $this->transactions->first();
        if ($latest) {
            return $latest->created_at;
        } else {
            return null;
        }
    }

    public function scopeRecentActivity($query)
    {
        $query->orderByDesc(
            Transaction::select('transactions.created_at')
                ->join('accounts', 'accounts.id', '=', 'transactions.account_id')
                ->whereColumn('accounts.owner_id', '=', 'users.id')
                ->orderByDesc('transactions.created_at')
                ->take(1)
        );
    }

    public function getAuthPasswordName()
    {
        return 'password';
    }

    public function accounts()
    {
        return $this->hasMany(Account::class, 'owner_id', 'id')->orderBy('order', 'asc');
    }

    public function transactions()
    {
        return $this->hasManyThrough(Transaction::class, Account::class, 'owner_id', 'account_id')->orderBy('transaction_date', 'desc');
    }

    public function deposits()
    {
        return $this->hasManyThrough(Transaction::class, Account::class, 'owner_id', 'account_id')->where('transactions.type', 'deposit')->orderBy('transactions.transaction_date', 'desc');
    }

    public function withdrawals()
    {
        return $this->hasManyThrough(Transaction::class, Account::class, 'owner_id', 'account_id')->where('transactions.type', 'withdrawal')->orderBy('transactions.transaction_date', 'desc');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role')->using(UserRole::class)->withTimestamps();
    }

    public function userPreferences()
    {
        return $this->hasMany(UserPreference::class);
    }

    public function reward()
    {
        return $this->hasOne(Reward::class)->where('created_at', '>=', Carbon::now()->subtract(1, 'week'))->latest()->take(1);
    }

    public function ipLogs()
    {
        return $this->hasMany(IpLog::class);
    }
}
