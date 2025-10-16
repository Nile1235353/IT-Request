@extends('pages.layout')

@section('content')

    <div class="max-w-x6l mx-auto bg-white p-8 rounded-lg shadow">
    
        <h2 class="text-2xl font-bold text-indigo-700 mb-6 border-b pb-3">
            User Access Management (UI/Div Controls)
        </h2>
        
        <p class="text-gray-600 mb-6">
            ဤအပိုင်းတွင် ဝန်ထမ်းတစ်ဦးချင်းစီကို Dashboard ပေါ်မှ မည်သည့်အပိုင်း (Div) များကို မြင်ခွင့်၊ မမြင်ခွင့် ပေးမည်ကို သတ်မှတ်နိုင်ပါသည်။
        </p>

        <form action="{{ route('auth.updateDivControls', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            @php
                // Database ကနေ ဆွဲထုတ်ထားတဲ့ Model ကို ယူပါ
                $controls = $user->divControls ?? new App\Models\UserDivControl(); 
            @endphp

            <div class="space-y-4">
                
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Infrastructure (Hardware) Dashboard</span>
                        <span class="text-sm text-gray-500">Infrastructure Requests များနှင့် Status များ။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_infra_dashboard" value="1" class="sr-only peer"
                            {{ $controls->can_view_infra_dashboard ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Infrastructure Request Form Access</span>
                        <span class="text-sm text-gray-500">Hardware တောင်းဆိုမှု Form ဝင်ခွင့်။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_infra_request_form" value="1" class="sr-only peer"
                            {{ $controls->can_view_infra_request_form ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Infrastructure Request List</span>
                        <span class="text-sm text-gray-500">Infrastructure ပိုင်းဆိုင်ရာ တောင်းဆိုမှုများ စာရင်း။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_infra_request_list" value="1" class="sr-only peer"
                            {{ $controls->can_view_infra_request_list ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Software Dashboard</span>
                        <span class="text-sm text-gray-500">Software Requests များနှင့် Status များ။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_software_dashboard" value="1" class="sr-only peer"
                            {{ $controls->can_view_software_dashboard ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Software Request Form Access</span>
                        <span class="text-sm text-gray-500">Software တောင်းဆိုမှု Form ဝင်ခွင့်။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_software_request_form" value="1" class="sr-only peer"
                            {{ $controls->can_view_software_request_form ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Software Request List</span>
                        <span class="text-sm text-gray-500">Software ပိုင်းဆိုင်ရာ တောင်းဆိုမှုများ စာရင်း။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_software_list" value="1" class="sr-only peer"
                            {{ $controls->can_view_software_list ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Data Center Dashboard</span>
                        <span class="text-sm text-gray-500">Data Center Requests များနှင့် Status များ။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_datacenter_dashboard" value="1" class="sr-only peer"
                            {{ $controls->can_view_datacenter_dashboard ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Data Center Request Form Access</span>
                        <span class="text-sm text-gray-500">Server/Rack တောင်းဆိုမှု Form ဝင်ခွင့်။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_data_center_form" value="1" class="sr-only peer"
                            {{ $controls->can_view_data_center_form ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="flex flex-col">
                        <span class="text-gray-800 font-medium">Data Center Request List</span>
                        <span class="text-sm text-gray-500">Data Center ပိုင်းဆိုင်ရာ တောင်းဆိုမှုများ စာရင်း။</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="can_view_data_center_list" value="1" class="sr-only peer"
                            {{ $controls->can_view_data_center_list ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
                
                <div class="mt-8 pt-4 border-t">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg transition duration-150">
                        Save UI Permissions
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection