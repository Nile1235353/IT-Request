<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str as SupportStr;
use Illuminate\Support\InteractsWithTime;
use Illuminate\Support\InteractsWithRateLimiting;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Login ဝင်ထားပြီးသားဆိုရင် အရင် session ကို ဖျက်ပြီးမှ login form ကိုပြမယ်
        if (Auth::check()) {
            Auth::guard('web')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }
        
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Rate Limit စစ်ဆေးခြင်း (Breeze Feature)
        $request->ensureIsNotRateLimited();

        // 2. UMS (External System) သို့ အရင် Login ဝင်ပါမည်
        try {
            // UMS Login API Call
            $response = Http::post('https://user.asia/api/login', [
                'email' => $request->email,
                'password' => $request->password,
                'device_name' => 'ClientProjectUser',
            ]);

            // 3. UMS Login အောင်မြင်ခဲ့လျှင်
            if ($response->successful()) {
                $data = $response->json();
                
                // UMS Response ထဲမှ Data များကို ယူပါ
                $token = $data['access_token'] ?? $data['token']; 
                $umsUser = $data['user'];

                // 4. Local Database တွင် User ပြန်သိမ်းပါ (Sync)
                // updateOrCreate ကြောင့် Local မှာ မရှိရင် အသစ်ဆောက်ပေးပြီး၊ ရှိရင် Update လုပ်ပေးပါလိမ့်မယ်
                $user = User::updateOrCreate(
                    ['email' => $umsUser['email']],
                    [
                        'name' => $umsUser['name'],
                        // Password ကို Local မှာလည်း သိမ်းထားနိုင်သည် (Optional)
                        'password' => Hash::make($request->password),
                        // UMS မှ Role ပါလာလျှင် ထည့်သိမ်းနိုင်သည်
                        // 'role' => $umsUser['role'] ?? 'user',
                    ]
                );

                // 5. Local Login ဝင်ခွင့်ပြုလိုက်ပါ
                Auth::login($user, $request->boolean('remember'));
                
                // Rate Limit ကို ရှင်းလင်းခြင်း
                $request->session()->regenerate();
                
                // 6. Token ကို Session တွင်သိမ်းပါ
                session(['ums_access_token' => $token]);

                return redirect()->intended(route('dashboard', absolute: false));
            }
        } catch (\Exception $e) {
            // Connection Error ရှိလျှင် Log ထုတ်နိုင်သည်
            // \Log::error("UMS Connection Error: " . $e->getMessage());
        }

        // 7. Login မအောင်မြင်လျှင် Error ပြပါ
        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout လုပ်ရင် UMS Token ကိုပါ Session ကနေ ဖျက်ပစ်သင့်ပါတယ်
        session()->forget('ums_access_token');

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
