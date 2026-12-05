<?php
namespace App\Providers;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    // public const HOME = '/dashboard';
     public const HOME = '/redirect-by-role';
    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Polling printer otomatis: kuota per akun + per lokasi, jadi beberapa printer
        // di lokasi berbeda yang memakai akun yang sama tidak saling menghabiskan kuota.
        // 120/menit = cukup untuk polling tiap 1 detik per lokasi.
        RateLimiter::for('printer', function (Request $request) {
            $who = $request->user()?->id ?: $request->ip();
            $location = Str::lower(trim((string) $request->query('location', '')));

            return Limit::perMinute(120)->by('printer|' . $who . '|' . $location);
        });

        // Batasi percobaan login (web & API) untuk mencegah brute force.
        RateLimiter::for('login', function (Request $request) {
            $username = Str::lower((string) $request->input('username'));

            $response = function (Request $request, array $headers) {
                $seconds = $headers['Retry-After'] ?? 60;
                $message = "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.";

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['success' => false, 'message' => $message], 429, $headers);
                }

                return redirect('/')->with('error', $message)->withInput($request->only('username'));
            };

            return [
                // maks 5 percobaan per menit untuk kombinasi username + IP
                Limit::perMinute(5)->by($username.'|'.$request->ip())->response($response),
                // maks 20 percobaan per menit per IP (mencegah tebak banyak username)
                Limit::perMinute(20)->by('ip|'.$request->ip())->response($response),
            ];
        });
    }
}
