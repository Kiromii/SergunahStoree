<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Role;

class SocialAuthController extends Controller
{
    protected array $providers = ['google', 'facebook'];

    public function redirect(Request $request, string $provider)
    {
        if (!in_array($provider, $this->providers)) {
            abort(404);
        }

        // Check that the provider is configured (client_id and client_secret present)
        $clientId = config("services.$provider.client_id");
        $clientSecret = config("services.$provider.client_secret");

        if (empty($clientId) || empty($clientSecret)) {
            // Provide a friendly error back to the login page instead of redirecting to the provider
            return redirect()->route('login')->with('error', 'Provider ' . ucfirst($provider) . ' belum dikonfigurasi. Periksa pengaturan environment (client_id / client_secret).');
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request, string $provider)
    {
        if (!in_array($provider, $this->providers)) {
            abort(404);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            // Common failure is "Invalid state" when sessions aren't persisted (local dev, proxy, etc.).
            // Try a stateless fallback once before failing.
            try {
                $socialUser = Socialite::driver($provider)->stateless()->user();
            } catch (\Exception $e2) {
                // give a helpful message when both attempts fail
                \Log::warning('Social auth failed for provider ' . $provider . ': ' . $e->getMessage() . ' / ' . $e2->getMessage());
                return redirect()->route('login')->with('error', 'Login via ' . ucfirst($provider) . ' gagal. Pastikan konfigurasi OAuth (client id / secret / redirect) benar dan sesi bekerja.');
            }
        }

        // Use email as primary key -- if no email, fail gracefully
        $email = $socialUser->getEmail();
        if (!$email) {
            return redirect()->route('login')->with('error', 'Tidak dapat memperoleh email dari ' . ucfirst($provider));
        }

        $providerId = $socialUser->getId();

        // Prefer lookup by provider_name + provider_id (linked social account)
        $user = User::where('provider_name', $provider)
            ->where('provider_id', $providerId)
            ->first();

        if (!$user) {
            // fall back to email lookup
            $user = User::where('email', $email)->first();
        }

        if (!$user) {
            // create new user and record provider info
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? $email,
                'email' => $email,
                'password' => Hash::make(Str::random(24)),
                'email_verified_at' => now(),
                'provider_name' => $provider,
                'provider_id' => $providerId,
            ]);

            // attach default role if exists
            $role = Role::where('name', 'Customer')->first();
            if ($role) {
                $user->role()->associate($role);
                $user->save();
            }
        } else {
            // If user exists (found by provider or email), ensure provider fields are set
            $updated = false;
            if (!$user->provider_name) {
                $user->provider_name = $provider;
                $updated = true;
            }
            if (!$user->provider_id) {
                $user->provider_id = $providerId;
                $updated = true;
            }
            if ($updated) {
                $user->save();
            }
        }

        Auth::login($user, true);

        return redirect()->intended('/beranda/sesudah');
    }
}
