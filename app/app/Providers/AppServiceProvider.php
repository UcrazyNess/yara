<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Question;
use App\Models\Message;
use App\Models\Profile;
use App\Models\User;

use App\Policies\PostPolicy;
use App\Policies\QuestionPolicy;
use App\Policies\MessagePolicy;
use App\Policies\ProfilePolicy;
use App\Policies\UserPolicy;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    $policies = [
        Post::class => PostPolicy::class,
        Question::class => QuestionPolicy::class,
        Message::class => MessagePolicy::class,
        Profile::class => ProfilePolicy::class,
        User::class => UserPolicy::class,
    ];

    foreach ($policies as $model => $policy) {
        Gate::policy($model, $policy);
    }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
