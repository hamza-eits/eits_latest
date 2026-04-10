<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\Crm\Job;
use App\Models\Startup\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
  /**
   * The model to policy mappings for the application.
   *
   * @var array<class-string, class-string>
   */
  protected $policies = [
    // 'App\Models\Model' => 'App\Policies\ModelPolicy',
  ];

  /**
   * Register any authentication / authorization services.
   *
   * @return void
   */
  public function boot()
  {
    $this->registerPolicies();

    // Allow if user is admin or the assigned editor of the job
    Gate::define('can-update-job', function (User $user, Job $job) {
      return $user->hasRole(['admin']) || $job->editor_id === $user->id;
    });
  }
}
