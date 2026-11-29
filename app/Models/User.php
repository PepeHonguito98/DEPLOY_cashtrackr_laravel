<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ForgotPasswordEmail;
use App\Notifications\VerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Cashier\Billable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, Billable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendEmailVerificationNotification()
    {
        // dd('Sending email verification notification');
        $this->notify(new VerifyEmail);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ForgotPasswordEmail($token));
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function currentPlan() : ?string
    {
        if (!$this->subscribed('default')) 
        {
            return null;
        }

        return match (true) 
        {
            $this->subscribedToPrice(config('services.stripe.price_ai_yearly'), 'default') => 'yearly',
            $this->subscribedToPrice(config('services.stripe.price_ai_monthly'), 'default') => 'monthly',
            default => null
        };
    }

    public function isOnMonthlyPlan(): bool
    {
        return $this->currentPlan() === 'monthly';
    }

    public function isOnYearlyPlan(): bool
    {
        return $this->currentPlan() === 'yearly';
    }   
}
