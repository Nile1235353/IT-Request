<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\UserDivControl as DivControl;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View|RedirectResponse
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', '❌ Access Denied: Admin only.');
        }

        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin,user'],
            'employee_id' => ['required', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'employee_id' => $request->employee_id,
            'department' => $request->department,
            'location' => $request->location,
            'phone' => $request->phone,
        ]);

        // 2. User Role ပေါ်မူတည်ပြီး DivControl ကို create လုပ်ပါ
        if ($user->role === 'admin') {
            // Role က 'admin' ဖြစ်ခဲ့လျှင်
            DivControl::create([
                'user_id' => $user->id,
                'can_view_infra_dashboard' => true,
                'can_view_infra_request_form' => true,
                'can_view_infra_request_list' => true,
                'can_view_software_dashboard' => true,
                'can_view_software_request_form' => true,
                'can_view_software_list' => true,
                'can_view_datacenter_dashboard' => true,
                'can_view_data_center_form' => true,
                'can_view_data_center_list' => true,
                // ဒီနေရာမှာ Admin အတွက်ပေးချင်တဲ့ control column တွေကိုထည့်ပါ
                // ဥပမာ:
                // 'can_view_dashboard' => true,
                // 'can_edit_settings' => true,
            ]);
        } else {
            // Role က 'user' ဖြစ်ခဲ့လျှင်
            DivControl::create([
                'user_id' => $user->id,
                'can_view_infra_dashboard' => false,
                'can_view_infra_request_form' => true,
                'can_view_infra_request_list' => true,
                'can_view_software_dashboard' => false,
                'can_view_software_request_form' => true,
                'can_view_software_list' => true,
                'can_view_datacenter_dashboard' => false,
                'can_view_data_center_form' => true,
                'can_view_data_center_list' => true,
                // ဒီနေရာမှာ User အတွက်ပေးချင်တဲ့ control column တွေကိုထည့်ပါ
                // ဥပမာ:
                // 'can_view_dashboard' => false,
                // 'can_edit_settings' => false,
            ]);
        }

        event(new Registered($user));

        return redirect(route('userlist', absolute: false));
    }
}
