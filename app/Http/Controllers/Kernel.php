'api' => [
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class, // optional for SPA; ok if present
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
