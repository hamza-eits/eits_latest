<?php

namespace App\Models\Startup;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    // protected static function booted(): void
    // {
    //     if (auth()->check()) {
    //         $user = auth()->user();

    //         if (!in_array($user->type, ['admin'])) {
    //             static::addGlobalScope('user-list', function (Builder $builder) use ($user) {
    //                 $builder->where('id', $user->id);
    //             });
    //         }
    //     }
    // }


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];
    protected $table = 'users';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function getUserList()
    {
        $user = Auth::user();

        // Build the query to get users
        $users = self::query()
            // Apply condition only if the user exists and is NOT an admin
            ->when(
                $user && !$user->hasRole('admin'),
                function ($query) use ($user) {
                    $query->where('id', $user->id);
                }
            )
            ->get(); // Execute the query and get the results as a collection

        // If more than one user is returned (e.g., for admin/agent), prepend a "Choose..." option
        if (count($users) > 1) {
            $users->prepend((object)[
                'id' => null,
                'name' => 'Choose...',
            ]);
        }

        return $users;
    }
}
