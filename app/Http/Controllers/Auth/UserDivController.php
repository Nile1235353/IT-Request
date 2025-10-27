<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserDivController extends Controller
{
    //
    // AdminController@updateDivControls

    public function viewDivControls(User $user)
    {
        // 🚨 Authorization: Admin တွေပဲ ဝင်ခွင့်ပြုဖို့ check ပါ
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Blade က $user->divControls ကို တိုက်ရိုက် ခေါ်လို့ရပေမယ့်၊ 
        // ဤနေရာတွင် eager load လုပ်ထားခြင်းသည် ပိုကောင်းသည်
        $user->load('divControls'); 
        
        // Blade File ကို ပြသရန်
        // ဤ view path ကို သင့် project နဲ့ ကိုက်ညီအောင် ပြင်ဆင်ပါ
        return view('auth.userdivcontrol', compact('user')); 
    }

    /**
     * Update the specified user's UI permissions in the database.
     */
    public function updateDivControls(Request $request, User $user)
    {
        // 🚨 Authorization: Admin တွေပဲ update လုပ်ခွင့်ပြုဖို့ check ပါ
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Validation (Checkbox က 0/1 ဖြစ်လို့ boolean ကို သုံးပါ)
        $request->validate([
            'can_view_infra_dashboard' => 'nullable|boolean',
            'can_view_infra_request_form' => 'nullable|boolean',
            'can_view_infra_request_list' => 'nullable|boolean',
            'can_view_software_dashboard' => 'nullable|boolean',
            'can_view_software_request_form' => 'nullable|boolean',
            'can_view_software_list' => 'nullable|boolean',
            'can_view_datacenter_dashboard' => 'nullable|boolean',
            'can_view_data_center_form' => 'nullable|boolean',
            'can_view_data_center_list' => 'nullable|boolean',
            // ... လိုအပ်သလို Div Field များ ထပ်ထည့်နိုင်သည် ...
        ]);

        // Form ကနေ Ticked/Unticked တန်ဖိုးများကို တိုက်ရိုက်ယူပြီး Database ကို Update လုပ်သည်
        // Checkbox မပါလာရင် null ဖြစ်တဲ့အတွက် has() နဲ့ စစ်ပြီး default 0 ပေးရမည်
        $data = [
            'can_view_infra_dashboard' => $request->has('can_view_infra_dashboard'),
            'can_view_infra_request_form' => $request->has('can_view_infra_request_form'),
            'can_view_infra_request_list' => $request->has('can_view_infra_request_list'),
            'can_view_software_dashboard' => $request->has('can_view_software_dashboard'),
            'can_view_software_request_form' => $request->has('can_view_software_request_form'),
            'can_view_software_list' => $request->has('can_view_software_list'),
            'can_view_datacenter_dashboard' => $request->has('can_view_datacenter_dashboard'),
            'can_view_data_center_form' => $request->has('can_view_data_center_form'),
            'can_view_data_center_list' => $request->has('can_view_data_center_list'),
            // ... လိုအပ်သလို Div Field များ ထပ်ထည့်နိုင်သည် ...
        ];
        
        // 1. User ရဲ့ Div Control Record ရှိမရှိ စစ်ဆေးပြီး မရှိရင် အသစ်ဖန်တီး၊ ရှိရင် Update လုပ်
        $user->divControls()->updateOrCreate(
            ['user_id' => $user->id], // ရှာဖွေရမည့် key
            $data // Update လုပ်ရမည့် data
        );

        return redirect()->back()->with('success', 'User access permissions updated successfully!');
    }
}
