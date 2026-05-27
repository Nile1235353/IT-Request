<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\It_Request;
use App\Models\Software_Request;
use App\Models\DataCenter_Request;
use Illuminate\Support\Str;
use App\Mail\SoftwareRequestCreateMail; // သင့် Mailable class
use Illuminate\Support\Facades\Mail;
use App\Mail\SoftwareRequestProgressMail; 
use Illuminate\Support\Facades\Config; 
use Illuminate\Support\Facades\Log;
use App\Mail\SoftwareJobDoneMail;
use App\Mail\SoftwareLaunchedMail;
use App\Mail\SoftwareCompletedMail;
use App\Models\User;
use App\Exports\RequestsExport; // ✅ အခုဖန်တီးလိုက်တဲ့ Export Class ကို import လုပ်ပါ
use App\Exports\SoftwareRequestsExport; // ✅ Software Export Class ကို import လုပ်ပါ
use App\Exports\DataCenterRequestsExport; // ✅ Data Center Export Class ကို import လုပ်ပါ
use Maatwebsite\Excel\Facades\Excel; // ✅ Excel Facade ကို import လုပ်ပါ

class ItRequestController extends Controller
{
    //
    // Index

    public function index(Request $request) 
    {
        // [1] URL မှ filter status များကို ဖတ်ပါ။ Default 'All'
        $filterStatus = $request->query('status', 'All');
        $filterSoftwareStatus = $request->query('software_status', 'All'); 
        $filterDataCenterStatus = $request->query('datacenter_status', 'All'); // <-- [NEW] Data Center filter

        // ယခုလနှင့် ယခုနှစ်ကို ရယူရန် (Query များတွင်ပါ အသုံးပြုရန် အပေါ်သို့ ရွှေ့လိုက်ပါသည်)
        $currentMonth = \Carbon\Carbon::now()->month;
        $currentYear = \Carbon\Carbon::now()->year;

        // ===================================
        // [2] INFRASTRUCTURE REQUESTS QUERY
        // ===================================
        $query = It_Request::query();

        if (auth()->check()) {
            if (auth()->user()->role !== 'admin') {
                // Admin မဟုတ်လျှင် Location နှင့် Department အလိုက်သာ ပြပါ။
                $query->where('Location', auth()->user()->location)
                      ->where('Department', auth()->user()->department);
            }
        } else {
            $query->where('id', null); // Login မဝင်ထားလျှင် ဘာမှမပြပါ။
        }

        if ($filterStatus !== 'All') {
            $query->where('status', $filterStatus);
        }

        // Pagination အတွက် page name 'infra_page' သုံးပါ။
        $services = $query->orderBy('id', 'desc')
                           ->paginate(5, ['*'], 'infra_page') 
                           ->withQueryString(); 

        // ===================================
        // [3] SOFTWARE REQUESTS QUERY
        // ===================================
        $softwareQuery = Software_Request::query(); 

        if (auth()->check()) {
            if (auth()->user()->role !== 'admin') {
                 // Admin မဟုတ်လျှင် Department အလိုက်သာ ပြပါ။
                 $softwareQuery->where('Department', auth()->user()->department);
            }
        } else {
             $softwareQuery->where('id', null); 
        }
        
        if ($filterSoftwareStatus !== 'All') { 
            $softwareQuery->where('status', $filterSoftwareStatus); 
        }

        // Pagination အတွက် page name 'software_page' သုံးပါ။
        $software_services = $softwareQuery->orderBy('id', 'desc') 
                                           ->paginate(10, ['*'], 'software_page') 
                                           ->withQueryString(); 

        // ===================================
        // [4] DATA CENTER REQUESTS QUERY (ပြင်ဆင်ပြီး)
        // ===================================
        $dataCenterQuery = DataCenter_Request::query(); 

        // Data Center အတွက် Auth logic (လိုအပ်လျှင် Department အလိုက် စစ်ရန် ပြင်ဆင်ပါ)
        if (auth()->check()) {
             if (auth()->user()->role !== 'admin') {
                 // ဥပမာ: Admin မဟုတ်လျှင် Department အလိုက် စစ်ရန်
                 $dataCenterQuery->where('Department', auth()->user()->department); 
             }
        } else {
              $dataCenterQuery->where('id', null); 
        }

        if ($filterDataCenterStatus !== 'All') { 
            $dataCenterQuery->where('status', $filterDataCenterStatus); 
        }

        // Pagination အတွက် page name 'datacenter_page' သုံးပါ။
        $datacenter_services = $dataCenterQuery->orderBy('id', 'desc') 
                                                ->paginate(10, ['*'], 'datacenter_page') 
                                                ->withQueryString(); 

        // ===================================
        // [5] STATS CALCULATIONS (Auth Logic ထည့်သွင်းပြီး)
        // ===================================
        $today = \Carbon\Carbon::today();
        
        // --- Infra Stats ---
        $stats_query = It_Request::query();
        if (auth()->check() && auth()->user()->role !== 'admin') {
            $stats_query->where('Location', auth()->user()->location)
                        ->where('Department', auth()->user()->department);
        }
        $stats = [
            'today'       => (clone $stats_query)->whereDate('created_at', $today)->count(),
            'open'        => (clone $stats_query)->where('status', 'open')->count(),
            'in progress' => (clone $stats_query)->where('status', 'in progress')->count(),
            // ဒီလအတွင်း Complete ဖြစ်သွားတဲ့ Data ကိုသာ ရေတွက်ရန် updated_at ကို စစ်ထားပါသည်
            'completed'   => (clone $stats_query)->where('status', 'completed')
                                                 ->whereMonth('updated_at', $currentMonth)
                                                 ->whereYear('updated_at', $currentYear)->count(),
        ];

        // --- Software Stats ---
        $software_stats_query = Software_Request::query();
        if (auth()->check() && auth()->user()->role !== 'admin') {
             $software_stats_query->where('Department', auth()->user()->department);
        }
        $software_stats = [
            'today'       => (clone $software_stats_query)->whereDate('created_at', $today)->count(),
            'open'        => (clone $software_stats_query)->where('status', 'open')->count(),
            'in progress' => (clone $software_stats_query)->where('status', 'in progress')->count(),
            'job done'    => (clone $software_stats_query)->where('status', 'Job Done')->count(), 
            'launched'    => (clone $software_stats_query)->where('status', 'Launched')->count(), 
            // ဒီလအတွင်း Complete ဖြစ်သွားတဲ့ Data ကိုသာ ရေတွက်ရန်
            'completed'   => (clone $software_stats_query)->where('status', 'completed')
                                                          ->whereMonth('updated_at', $currentMonth)
                                                          ->whereYear('updated_at', $currentYear)->count(),
        ];

        // --- Data Center Stats ---
        $datacenter_stats_query = DataCenter_Request::query();
        if (auth()->check() && auth()->user()->role !== 'admin') {
             // Data Center အတွက် Auth logic (လိုအပ်လျှင် ထည့်ပါ)
             // $datacenter_stats_query->where('Department', auth()->user()->department);
        }
        $datacenter_stats = [
            'today'       => (clone $datacenter_stats_query)->whereDate('created_at', $today)->count(),
            'open'        => (clone $datacenter_stats_query)->where('status', 'open')->count(),
            'in progress' => (clone $datacenter_stats_query)->where('status', 'in progress')->count(),
            // ဒီလအတွင်း Complete ဖြစ်သွားတဲ့ Data ကိုသာ ရေတွက်ရန်
            'completed'   => (clone $datacenter_stats_query)->where('status', 'completed')
                                                            ->whereMonth('updated_at', $currentMonth)
                                                            ->whereYear('updated_at', $currentYear)->count(),
        ];
 
        // ===================================
        // [6] PASS DATA TO VIEW
        // ===================================
        $it_officers = User::where('role', 'Admin')->get(); // Infra assign အတွက် (လိုအပ်လျှင်)

        return view('dashboard', compact(
            'services',             // Filtered Infra Requests
            'it_officers',          // For Infra Modal
            'stats',                // Infra Stats
            'software_services',    // Filtered Software Requests
            'software_stats',       // Software Stats
            'datacenter_services',  // Filtered Data Center Requests
            'datacenter_stats',     // Data Center Stats
            'filterStatus',         // Current Infra filter
            'filterSoftwareStatus', // Current Software filter
            'filterDataCenterStatus'// Current Data Center filter
        ));
    }

    // ... (သင်၏ အခြား method များ ... update, export, etc.)

    /*
    * အရေးကြီးမှတ်ချက်:
    * သင်၏ export function (ဥပမာ 'requests.export') ကိုလည်း 
    * $request->query('status') ကို လက်ခံပြီး filter လုပ်နိုင်အောင် 
    * index() method ထဲက logic လိုမျိုး ပြင်ဆင်ပေးဖို့ လိုအပ်ပါလိမ့်မယ်။
    */

    // Create Request

    // public function store(request $request) {
    //     // dd($request->all());
    //     $service = It_Request::create($request->all());
    //     return redirect(route('dashboard'));
    // }

    public function store(Request $request)
    {
        $request->validate([
            'Requester_Name' => 'required|string|max:255',
            'Employee_ID' => 'required|string|max:50',
            'Requester_Phone' => 'nullable|string|max:20',
            'Department' => 'required|string',
            'Location' => 'nullable|string|max:255',
            // 'Priority' => 'required|in:Low,Medium,High,Critical',
            'Issue_Category' => 'required|string',
            // 'is_fixed' => 'nullable|string|in:Yes,No',
            // 'Fixed_Details' => 'nullable|string|max:1000',
            'Request_Description' => 'required|string|max:500',
            'IT_Officer' => 'nullable|string|max:100',
            'Remark' => 'nullable|string|max:1000',
            'Other_Category' => 'nullable|string|max:255',
        ]);

        // If "Other" is selected, use the text input value
        $issueCategory = $request->Issue_Category;
        if ($issueCategory === 'Other' && $request->Other_Category) {
            $issueCategory = $request->Other_Category;
        }

        // Use submitted location or fallback to current user's location
        $location = $request->Location ?? auth()->user()->location;

        It_Request::create([
            'Requester_Name' => $request->Requester_Name,
            'Employee_ID' => $request->Employee_ID,
            'Requester_Phone' => $request->Requester_Phone,
            'Department' => $request->Department,
            // 'Location' => $request->Location,
            'Location' => $location, // <-- default to logged-in user location if null
            // 'Priority' => $request->Priority,
            'Issue_Category' => $issueCategory, // <-- overwrite if Other
            // 'is_fixed' => $request->is_fixed ?? 'No', // default to 'No' if not provided
            // 'Fixed_Details' => $request->Fixed_Details,
            'Request_Description' => $request->Request_Description,
            // 'Remark' => $request->Remark,
            'IT_Officer' => $request->IT_Officer ?? 'Null',
            'Remark' => $request->Remark ?? 'Null', // default to empty string if not provided
        ]);

        return redirect()->back()->with('success', 'Service request added successfully.');
        //  return back()->withInput(); // old() helper သုံးဖို့
    }

    // For Softare Request Store

    public function softwareStore(Request $request)
    {
        $request->validate([
            'Requester_Name'      => 'required|string|max:255',
            'Employee_ID'         => 'required|string|max:50',
            'Requester_Email'     => 'nullable|email|max:255',
            'Requester_Phone'     => 'nullable|string|max:20',
            'Department'          => 'required|string|max:100',
            'Location'            => 'nullable|string|max:255',
            'Request_Date'        => 'nullable|date',
            'In_Progress_Date'    => 'nullable|date',
            'Priority'            => 'nullable|in:Low,Medium,High,Critical',
            'System'              => 'nullable|string|max:100',
            'Type'                => 'nullable|string|max:100',
            'Issue_Category'      => 'nullable|string|max:100',
            'Other_Category'      => 'nullable|string|max:255',
            'Request_Description' => 'required|string|max:500',
            'Assignee'            => 'nullable|string|max:100',
            'Software_Comment'    => 'nullable|string|max:1000',
            'Testers'             => 'nullable|string|max:255',
            'Launched_Date'       => 'nullable|date',
            'Job_Done_Date'       => 'nullable|date', // ❗️ တစ်ခုကို ဖယ်လိုက်ပါပြီ
            'User_Feedback'       => 'nullable|string|max:1000',
            'Remark'              => 'nullable|string|max:1000',
        ]);

        $issueCategory = $request->Issue_Category;
        if ($issueCategory === 'Other' && $request->Other_Category) {
            $issueCategory = $request->Other_Category;
        }

        $ticketId = 'TCKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        // ❗️ 1. Data create လုပ်ပြီး $softwareRequest variable ထဲကို သိမ်းလိုက်ပါ
        $softwareRequest = Software_Request::create([
            'ticket_id'           => $ticketId,
            'requester_name'      => $request->Requester_Name,
            'employee_id'         => $request->Employee_ID,
            'requester_email'     => $request->Requester_Email,
            'requester_phone'     => $request->Requester_Phone,
            'department'          => $request->Department,
            'location'            => $request->Location,
            'request_date'        => now()->toDateString(),
            'in_progress_date'    => null,
            'priority'            => $request->Priority ?? 'Low', // ❗️ 2. '?? Null' ကို ဖယ်လိုက်ပါ
            'system'              => $request->System,
            'type'                => $request->Type,
            'issue_category'      => $issueCategory ?? 'Null',
            'other_category'      => $request->Other_Category ?? 'Null',
            'request_description' => $request->Request_Description,
            'assignee'            => $request->Assignee ?? 'Null',
            'software_comment'    => $request->Software_Comment ?? 'Null',
            'testers'             => $request->Testers ?? 'Null',
            'launched_date'       => null,
            'job_done_date'       => null,
            'job_close_date'      => null,
            'user_feedback'       => $request->User_Feedback ?? 'Null',
            'remark'              => $request->Remark ?? 'Null',
            'status'              => 'Open',
        ]);

        // Send Email to Request Receiver
        // try {
        //     // ❗️ 3. .env file ကနေ email ကို ခေါ်သုံးတာ ပိုကောင်းပါတယ်
        //     $receiverEmail = env('MAIL_RECEIVER_ADDRESS', 'rglscanner9@gmail.com');
        //     Mail::to($receiverEmail)->send(new SoftwareRequestNotification($softwareRequest));

        // } catch (\Exception $e) {
        //     // Email ပို့တာ မအောင်မြင်ရင်တောင် request ကိုတော့ သိမ်းပြီးသားဖြစ်ကြောင်း message ပြနိုင်ပါတယ်
        //     return redirect()->back()->with('warning', 'Request saved successfully, but failed to send notification email. Error: ' . $e->getMessage());
        // }

        // Mail ပို့မည့် Logic
        // $adminEmail = config('mail.admin_address'); // .env ကနေယူထားတဲ့ admin email
        
        $adminEmail = 'software@rgldryport.com'; // သင့် admin email ကို ဒီမှာ ထည့်ပါ
        $gmEmail = 'admin@gmail.com'; // သင့် GM email ကို ဒီမှာ ထည့်ပါ
        $ttEmail = 'tttin@rgldryport.com'; // သင့် TT email ကို ဒီမှာ ထည့်ပါ

        // Admin ကို Mail ပို့ပါ
        Mail::to($adminEmail)->send(new SoftwareRequestCreateMail($request));
        if($request->Location === 'Mandalay') {
            Mail::to($ttEmail)->send(new SoftwareRequestCreateMail($request));
        }
        elseif($request->Location === 'Yangon'){
            Mail::to($gmEmail)->send(new SoftwareRequestCreateMail($request));
        }

        return redirect()->back()->with('success', 'Software request added successfully and notification sent.');
    }

    // For Data Center Request Store

    public function dataCenterStore(Request $request)
    {
        // 1. Validate the incoming request data
        $validated = $request->validate([
            'Requester_Name'      => 'required|string|max:255',
            'Employee_ID'         => 'required|string|max:255',
            'Requester_Phone'     => 'required|string|max:255',
            'Department'          => 'required|string|max:255',
            'Location'           => 'nullable|string|max:255',
            // 'Priority'            => 'required|in:Low,Medium,High,Critical',
            'category'      => 'required|string|max:255',
            // 'Other_Category'      => 'nullable|string|max:255',
            'Request_Description' => 'required|string|max:255',
            'Remark'              => 'nullable|string',
        ]);

        // 2. Handle the 'Other' category logic
        $issueCategory = $request->category;
        if ($issueCategory === 'Other' && $request->otherCategoryDiv) {
            $issueCategory = $request->otherCategoryDiv;
        }

        // 3. Create a new service request record
        DataCenter_Request::create([
            'Requester_Name'      => $validated['Requester_Name'],
            'Employee_ID'         => $validated['Employee_ID'],
            'Requester_Phone'     => $validated['Requester_Phone'],
            'Department'          => $validated['Department'],
            'Location'            => $validated['Location'],
            // 'Priority'            => $validated['Priority'],
            'Issue_Category'      => $issueCategory,
            'Request_Description' => $validated['Request_Description'],
            // 'Remark'              => $validated['Remark'],
            'Remark'            => $validated['Remark'] ?? 'Null', // default to 'Null' if not provided
            // Add any other fields, like 'status', if needed
            'status'              => 'Open',
        ]);

        // 4. Redirect with a success message
        return redirect()->back()->with('success', 'Service request submitted successfully!');
    }

    

    // Change Status

    public function updateStatus(Request $request, $id)
    {
        // Only admins can change status
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', '❌ Access Denied: Admin role only.');
        }

        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        $req = It_Request::findOrFail($id);
        $req->status = $request->status;

        // If status is "In Progress", assign to currently logged-in user
        if ($request->status === 'In Progress') {
            $req->IT_Officer = auth()->user()->name; // or use 'name' if you store username
        }

        $req->save();

        return redirect()->back()->with('success', '✅ Status updated!');
    }

    // public function updateStatus(Request $request, $id)
    // {
    //     // 1. Only admins can change status (General Check)
    //     if (!auth()->check() || auth()->user()->role !== 'admin') {
    //         return redirect()->back()->with('error', '❌ Access Denied: Admin role only.');
    //     }

    //     $request->validate([
    //         'status' => 'required|string|max:255',
    //     ]);

    //     $req = It_Request::findOrFail($id);

    //     // 2. If status is being changed to "Completed", check for matching IT Officer
    //     if ($request->status === 'Completed') {
    //         // If the IT Officer name does NOT match the logged-in user's name
    //         if ($req->IT_Officer !== auth()->user()->name) {
    //             return redirect()->back()->with('error', '❌ This request can only be completed by the assigned IT Officer.');
    //         }
    //     }

    //     // 3. If status is "In Progress", assign the current user
    //     if ($request->status === 'In Progress') {
    //         $req->IT_Officer = auth()->user()->name;
    //     }

    //     $req->status = $request->status;
    //     $req->save();

    //     return redirect()->back()->with('success', '✅ Status updated!');
    // }




    //For Software

    public function softwareUpdateStatus(Request $request, $id)
    {
        // Authorization Check (Admin Role)
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', '❌ Access Denied: Admin role only.');
        }

        $request->validate([
            'status' => 'required|string|max:255',
            'priority' => 'nullable|in:Low,Medium,High,Critical',
            'software_comment' => 'nullable|string|max:1000',
            'assignee' => 'nullable|string|max:100',
            'testers' => 'nullable|string|max:100',
        ]);

        $req = Software_Request::findOrFail($id);
        $req->status = $request->status;
        
        $shouldSendDeptMail = false; // Mail ပို့ဖို့အတွက် flag
        $shouldSendJobDoneMail = false; // Job Done Mail ပို့ဖို့ အတွက်ပါ။
        $shouldSendLaunchedMail = false; // Job Launched Mail ပို့ဖို့ အတွက် ပါ။
        $shouldSendCompleteMail = false;


        // Status is being set to 'In Progress'
        if ($request->status === 'In Progress') {
            // ... [Data and Assignee update logic] ...
            
            if (is_null($req->in_progress_date)) {
                $req->in_progress_date = now();
            }
            if (is_null($req->assignee)) {
                $req->assignee = auth()->user()->name;
            } 
            
            $req->assignee = $request->assignee ?? $req->assignee;
            $req->priority = $request->priority ?? $req->priority ?? 'Low';
            $req->software_comment = $request->software_comment ?? $req->software_comment ?? null;
            
            $shouldSendDeptMail = true; // Mail ပို့ရန် Flag
        }
        
        // ... [Date Updates for Launched / Job Done] ...

        // if ($request->status === 'Launched' && is_null($req->launched_date)) {
        //     $req->launched_date = now();
        // }

        if ($request->status === 'Launched') {
            // ... [Data and Assignee update logic] ...
            
            if (is_null($req->launched_date)) {
                $req->launched_date = now();
            }

            $req->testers = $request->testers ?? $req->testers;

            // if (is_null($req->assignee)) {
            //     $req->assignee = auth()->user()->name;
            // } 
            
            // $req->assignee = $request->assignee ?? $req->assignee;
            // $req->priority = $request->priority ?? $req->priority ?? 'Low';
            // $req->software_comment = $request->software_comment ?? $req->software_comment ?? null;
            
            $shouldSendLaunchedMail = true; // Mail ပို့ရန် Flag
        }

        // if ($request->status === 'Job Done' && is_null($req->job_done_date)) {
        //     $req->job_done_date = now();
        // }

        if ($request->status === 'Job Done') {
            // ... [Data and Assignee update logic] ...
            
            if (is_null($req->job_done_date)) {
                $req->job_done_date = now();
            }
            // if (is_null($req->assignee)) {
            //     $req->assignee = auth()->user()->name;
            // } 
            
            // $req->assignee = $request->assignee ?? $req->assignee;
            // $req->priority = $request->priority ?? $req->priority ?? 'Low';
            // $req->software_comment = $request->software_comment ?? $req->software_comment ?? null;
            
            $shouldSendJobDoneMail = true; // Mail ပို့ရန် Flag
        }

        if ($request->status === 'Completed') {
            // ... [Data and Assignee update logic] ...
            
            if (is_null($req->job_close_date)) {
                $req->job_close_date = now();
            }
            // if (is_null($req->assignee)) {
            //     $req->assignee = auth()->user()->name;
            // } 
            
            // $req->assignee = $request->assignee ?? $req->assignee;
            // $req->priority = $request->priority ?? $req->priority ?? 'Low';
            // $req->software_comment = $request->software_comment ?? $req->software_comment ?? null;
            
            $shouldSendCompleteMail = true; // Mail ပို့ရန် Flag
        }

        $req->save(); // Database ကို Save လုပ်သည်
        
        
        // 🔔 Department Mail Routing Logic
        if ($shouldSendDeptMail) {
            $departmentName = $req->department; // Request ရဲ့ Department ကို ယူပါ
            $location = $req->location;
            
            // 1. Config file ကနေ Receiver Email ကို ရှာဖွေပါ
            // $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            if($location === 'Mandalay'){
                $receiverEmail = Config::get('department_emails.mandalay_mapping.' . $departmentName);
            }
            elseif($location === 'Yangon'){
                $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            }
            
            // 2. Email ကို Config မှာ ရှာမတွေ့ခဲ့ရင် default admin ကို သုံးပါ
            if (empty($receiverEmail)) {
                $receiverEmail = Config::get('department_emails.default_receiver');
            }
            
            try {
                // Mail ကို သက်ဆိုင်ရာ Receiver Email ဆီသို့ ပို့သည်
                Mail::to($receiverEmail)->send(new SoftwareRequestProgressMail($req));
                if($location === 'Mandalay'){
                    Mail::to('tttin@rgldryport.com')->send(new SoftwareRequestProgressMail($req));
                }
                elseif($location === 'Yangon'){
                    Mail::to('admin@gmail.com')->send(new SoftwareRequestProgressMail($req));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send In Progress notification to Dept Admin: ' . $departmentName . ' Error: ' . $e->getMessage());
                return redirect()->back()->with('warning', 'Status updated successfully, but departmental notification email failed to send.');
            }
        }

        if ($shouldSendLaunchedMail) {
            $departmentName = $req->department; // Request ရဲ့ Department ကို ယူပါ
            $location = $req->location; // Request ရဲ့ Location ကို ယူပါ
            
            // 1. Config file ကနေ Receiver Email ကို ရှာဖွေပါ
            // $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            if($location === 'Mandalay'){
                $receiverEmail = Config::get('department_emails.mandalay_mapping.' . $departmentName);
            }
            elseif($location === 'Yangon'){
                $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            }
            
            // 2. Email ကို Config မှာ ရှာမတွေ့ခဲ့ရင် default admin ကို သုံးပါ
            if (empty($receiverEmail)) {
                $receiverEmail = Config::get('department_emails.default_receiver');
            }
            
            try {
                // Mail ကို သက်ဆိုင်ရာ Receiver Email ဆီသို့ ပို့သည်
                Mail::to($receiverEmail)->send(new SoftwareLaunchedMail($req));
                if($location === 'Mandalay'){
                    Mail::to('tttin@rgldryport.com')->send(new SoftwareLaunchedMail($req));
                }
                elseif($location === 'Yangon'){
                    Mail::to('admin@gmail.com')->send(new SoftwareLaunchedMail($req));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send In Progress notification to Dept Admin: ' . $departmentName . ' Error: ' . $e->getMessage());
                return redirect()->back()->with('warning', 'Status updated successfully, but departmental notification email failed to send.');
            }
        }

        if ($shouldSendJobDoneMail) {
            $departmentName = $req->department; // Request ရဲ့ Department ကို ယူပါ
            $location = $req->location; // Request ရဲ့ Location ကို ယူပါ

            // 1. Config file ကနေ Receiver Email ကို ရှာဖွေပါ
            // $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            if($location === 'Mandalay'){
                $receiverEmail = Config::get('department_emails.mandalay_mapping.' . $departmentName);
            }
            elseif($location === 'Yangon'){
                $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            }
            
            // 2. Email ကို Config မှာ ရှာမတွေ့ခဲ့ရင် default admin ကို သုံးပါ
            if (empty($receiverEmail)) {
                $receiverEmail = Config::get('department_emails.default_receiver');
            }
            
            try {
                // Mail ကို သက်ဆိုင်ရာ Receiver Email ဆီသို့ ပို့သည်
                Mail::to($receiverEmail)->send(new SoftwareJobDoneMail($req));
                if($location === 'Mandalay'){
                    Mail::to('tttin@rgldryport.com')->send(new SoftwareJobDoneMail($req));
                }
                elseif($location === 'Yangon'){
                    Mail::to('admin@gmail.com')->send(new SoftwareJobDoneMail($req));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send In Progress notification to Dept Admin: ' . $departmentName . ' Error: ' . $e->getMessage());
                return redirect()->back()->with('warning', 'Status updated successfully, but departmental notification email failed to send.');
            }
        }

        if ($shouldSendCompleteMail) {
            $departmentName = $req->department; // Request ရဲ့ Department ကို ယူပါ
            $location = $req->location; // Request ရဲ့ Location ကို ယူပါ
            
            // 1. Config file ကနေ Receiver Email ကို ရှာဖွေပါ
            // $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            if($location === 'Mandalay'){
                $receiverEmail = Config::get('department_emails.mandalay_mapping.' . $departmentName);
            }
            elseif($location === 'Yangon'){
                $receiverEmail = Config::get('department_emails.mapping.' . $departmentName);
            }
            
            // 2. Email ကို Config မှာ ရှာမတွေ့ခဲ့ရင် default admin ကို သုံးပါ
            if (empty($receiverEmail)) {
                $receiverEmail = Config::get('department_emails.default_receiver');
            }
            
            try {
                // Mail ကို သက်ဆိုင်ရာ Receiver Email ဆီသို့ ပို့သည်
                Mail::to($receiverEmail)->send(new SoftwareCompletedMail($req));
                if($location === 'Mandalay'){
                    Mail::to('tttin@rgldryport.com')->send(new SoftwareCompletedMail($req));
                }
                elseif($location === 'Yangon'){
                    Mail::to('admin@gmail.com')->send(new SoftwareCompletedMail($req));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send In Progress notification to Dept Admin: ' . $departmentName . ' Error: ' . $e->getMessage());
                return redirect()->back()->with('warning', 'Status updated successfully, but departmental notification email failed to send.');
            }
        }

        return redirect()->back()->with('success', '✅ Status updated successfully!');
    }



    //For Data Center

    public function dataCenterUpdateStatus(Request $request, $id)
    {

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', '❌ Access Denied: Admin role only.');
        }

        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        $req =DataCenter_Request::findOrFail($id);
        $req->status = $request->status;
        $req->save();

        return redirect()->back()->with('success', 'Status updated!');
    }




    // For IT INfra


    public function updateDescription(Request $request, $id)
    {
        // Admin only
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Request_Description' => 'required|string|max:255',
        ]);

        $service = It_Request::findOrFail($id);
        $service->Request_Description = $request->Request_Description;
        $service->save();

        return redirect()->back()->with('success', 'Request Description updated successfully!');
    }

    // Update Issue Category
    public function updateCategory(Request $request, $id)
    {

        // Check if the user is authenticated and has the 'admin' role
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Issue_Category' => 'required|string|max:255',
            // 'Other' ကို ရွေးမှသာ Other_Category ကို စစ်ပါမယ်။
            'Other_Category' => 'required_if:Issue_Category,Other|nullable|string|max:255',
        ]);

        $service = It_Request::findOrFail($id);

        // Issue_Category က 'Other' ဖြစ်ရင် Other_Category ရဲ့ တန်ဖိုးကို ယူပါ
        if ($request->input('Issue_Category') === 'Other') {
            $service->Issue_Category = $request->input('Other_Category');
        } else {
            // 'Other' မဟုတ်ရင် ပုံမှန်အတိုင်း Issue_Category ရဲ့ တန်ဖိုးကို ယူပါ
            $service->Issue_Category = $request->input('Issue_Category');
        }

        $service->save();

        return redirect()->back()->with('success', 'Issue Category updated successfully!');
    }

    public function updateLocation(Request $request, $id)
    {
        // Check if the user is authenticated and has the 'admin' role
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Location' => 'required|string|in:Yangon,Mandalay',
        ]);

        $service = It_Request::findOrFail($id);
        $service->Location = $request->input('Location');
        $service->save();

        return redirect()->back()->with('success', 'Location updated successfully!');
    }

    public function updateRemark(Request $request, $id)
    {
        // Check if the user is authenticated and has the 'admin' role
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Remark' => 'nullable|string',
        ]);

        $service = It_Request::findOrFail($id);
        $service->Remark = $request->input('Remark');
        $service->save();

        return redirect()->back()->with('success', 'Comment updated successfully!');
    }


    //For Data Center

    // Update Data Center Issue Category
    public function DataCenterupdateCategory(Request $request, $id)
    {

        // Check if the user is authenticated and has the 'admin' role
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Issue_Category' => 'required|string|max:255',
            // 'Other' ကို ရွေးမှသာ Other_Category ကို စစ်ပါမယ်။
            'Other_Category' => 'required_if:Issue_Category,Other|nullable|string|max:255',
        ]);

        $service = DataCenter_Request::findOrFail($id);

        // Issue_Category က 'Other' ဖြစ်ရင် Other_Category ရဲ့ တန်ဖိုးကို ယူပါ
        if ($request->input('Issue_Category') === 'Other') {
            $service->Issue_Category = $request->input('Other_Category');
        } else {
            // 'Other' မဟုတ်ရင် ပုံမှန်အတိုင်း Issue_Category ရဲ့ တန်ဖိုးကို ယူပါ
            $service->Issue_Category = $request->input('Issue_Category');
        }

        $service->save();

        return redirect()->back()->with('success', 'Issue Category updated successfully!');
    }

    // Data Center Update Description

    public function DataCenterUpdateDescription(Request $request, $id)
    {
        // Admin only
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Request_Description' => 'required|string|max:255',
        ]);

        $service = DataCenter_Request::findOrFail($id);
        $service->Request_Description = $request->Request_Description;
        $service->save();

        return redirect()->back()->with('success', 'Request Description updated successfully!');
    }

    public function DataCenterUpdateRemark(Request $request, $id)
    {

        // Admin only
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'You are not authorized to perform this action.');
        }

        $request->validate([
            'Remark' => 'nullable|string', // Remark is nullable, so no 'required'
        ]);

        $service = DataCenter_Request::findOrFail($id);
        $service->Remark = $request->input('Remark');
        $service->save();

        return redirect()->back()->with('success', 'Comment updated successfully!');
    }



    public function showForm($id) {
        return view('feedback.form', ['job_id' => $id]);
    }

    // public function submit(Request $request, $id) {
    //     // Validate & Save feedback
    //     // Software_Request::create([
    //     //     'job_id' => $id,
    //     //     'user_id' => auth()->id(),
    //     //     'feedback' => $request->feedback,
    //     // ]);

    //     // return redirect()->route('feedback.form', $id)->with('success', 'Thanks for your feedback!');
    //     $request->validate([
    //         'user_feedback' => 'nullable|string', // Remark is nullable, so no 'required'
    //     ]);

    //     $service = Software_Request::findOrFail($id);
    //     $service->user_feedback = $request->user_feedback;
    //     $service->save();

    //     return redirect()->back()->with('success', 'Comment updated successfully!');
    // }

    // App\Http\Controllers\Pages\ItRequestController.php ထဲက submit function

    // App\Http\Controllers\Pages\ItRequestController.php ထဲက submit function

public function submit(Request $request, $id)
{
    // 1. Validation
    $request->validate([
        // user_feedback ကို မဖြစ်မနေ ဖြည့်ခိုင်းရန်
        'user_feedback' => 'required|string|max:1000', 
    ]);

    $service = Software_Request::findOrFail($id);

    // 2. CRITICAL CHECK: Job ပြီးဆုံးပြီးသားဆိုရင် ထပ်မံလုပ်ဆောင်ခြင်းကို ပိတ်ပင်ပါ
    if ($service->status === 'Completed') {
        // Completed ဖြစ်ပြီးသားဖြစ်ကြောင်း Dashboard မှာ ပြသမည်
        return redirect()->route('dashboard')->with('info', '✅ This request is already completed. Thank you for your feedback.');
    }

    // 3. Data Update
    $service->user_feedback = $request->input('user_feedback');
    
    // 4. Status ကို 'Completed' သို့ မပြောင်းဘဲ၊ Job Close Date ကိုလည်း မသတ်မှတ်တော့ပါ။
    // Status သည် 'Launched' သို့မဟုတ် 'Job Done' အတိုင်း ဆက်ရှိနေမည်။
    
    $service->save();

    // 5. Redirect: Feedback ရရှိပြီးကြောင်း ပြသပြီး Dashboard ကို ပြန်ပို့ပါ
    return redirect()->route('dashboard')->with('success', '✅ Feedback recorded successfully! An Admin will finalize the request soon.');
}



// For Status Input

public function index1()
{
    // $services = Service::latest()->paginate(10); 
    $it_officers = User::where('role', 'Admin')->get(); // သင့် User table ပေါ်မူတည်၍ ပြင်ဆင်ပါ

    return view('pages.requestlist', [
        'services' => $services,
        'it_officers' => $it_officers 
    ]);

    return view('dashboard', compact('services','stats','software_services','software_stats','datacenter_services','datacenter_stats'));
}

    public function assign(Request $request, $id)
    {
        // 👮‍♂️ လုပ်ဆောင်ချက်ကို admin role ရှိသူသာ အသုံးပြုနိုင်အောင် စစ်ဆေးခြင်း
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', '❌ လုပ်ဆောင်ခွင့်မရှိပါ: Admin အဆင့်ရှိသူသာ အသုံးပြုနိုင်ပါသည်။');
        }

        // 📝 Modal Form ကနေ ပို့လိုက်တဲ့ data မှန်ကန်မှုရှိမရှိ စစ်ဆေးခြင်း
        $request->validate([
            'IT_Officer' => 'required|string|max:255', // Modal ကနေ ရွေးလိုက်တဲ့ IT Officer
            'Remark' => 'nullable|string',             // Modal မှာ ထည့်လိုက်တဲ့ Comment
            'stutus' => 'nullable|string',
        ]);

        // 🔎 သက်ဆိုင်ရာ Request ကို Database မှ ရှာဖွေခြင်း
        $req = It_Request::findOrFail($id);

        // 🔄 Request data များကို တစ်ပြိုင်နက်တည်း update လုပ်ခြင်း
        $req->update([
            'IT_Officer' => $request->IT_Officer,
            'Remark' => $request->Remark,
            'status' => 'In Progress', // Status ကိုပါ "In Progress" အဖြစ် တခါတည်း သတ်မှတ်ခြင်း
        ]);

        // ✅ အောင်မြင်ကြောင်း message နဲ့အတူ ယခင်စာမျက်နှာသို့ ပြန်သွားခြင်း
        return redirect()->back()->with('success', '✅ Request ကို အောင်မြင်စွာ သတ်မှတ်ပြီးပါပြီ။');
    }


    // Excel Export Functions 

    /**
     * ✅ Data များကို Excel သို့ Export လုပ်ခြင်း။
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function export(Request $request) 
    {
        // 1. Blade file က JavaScript က ပို့လိုက်တဲ့ 'status' query parameter ကို လက်ခံပါ။
        $status = $request->query('status');

        // 2. Database query ကို တည်ဆောက်ပါ။
        $query = It_Request::query(); // သင့် Model ကိုသုံးပါ (ဥပမာ Service)

        // 3. 'status' parameter ပါလာပြီး 'All' မဟုတ်ခဲ့လျှင်၊ query ကို filter လုပ်ပါ။
        if ($status && $status !== 'All') {
            $query->where('status', $status);
        }

        // 4. Filter လုပ်ထားသော data အားလုံးကို (pagination မပါဘဲ) ရယူပါ။
        //    (created_at အလိုက် အစဉ်လိုက်စီပေးထားပါတယ်)
        $dataToExport = $query->latest('created_at')->get();

        // 5. ဖန်တီးထားသော RequestsExport class ကို data ထည့်ပြီး Excel download လုပ်ပါ။
        return Excel::download(new RequestsExport($dataToExport), 'it_requests_export.xlsx');
    }


    // For Software Excel Export Functions

    // ==========================================================
    // METHOD FOR EXPORTING SOFTWARE REQUESTS (Modified to use FromCollection style)
    // ==========================================================
    // NOTE: This might belong in SoftwareRequestController or EventsController depending on your structure.
    public function exportSoftwareRequests(Request $request)
    {
        $filterSoftwareStatus = $request->query('software_status', 'All');

        // Reuse the query logic from index method
        $softwareQuery = Software_Request::query();

        if (auth()->check()) {
            if (auth()->user()->role !== 'admin') {
                 $softwareQuery->where('Department', auth()->user()->department);
            }
        } else {
             // Not logged in, redirect or deny access
             return redirect()->route('login');
        }

        if ($filterSoftwareStatus !== 'All') {
            $softwareQuery->where('status', $filterSoftwareStatus);
        }

        // Apply ordering (same as index)
        $query = $softwareQuery->orderBy('id', 'desc');

        // [MODIFIED] Fetch all data first (like your example)
        $dataToExport = $query->get(); // <-- Get Collection

        // Generate filename based on filter
        $filename = 'software_requests';
        if ($filterSoftwareStatus !== 'All') {
             $filename .= '_' . strtolower(str_replace(' ', '_', $filterSoftwareStatus));
        }
         $filename .= '_' . now()->format('Ymd_His') . '.xlsx'; // Add timestamp

        // Use the Export Class - Pass the fetched COLLECTION ($dataToExport)
        // IMPORTANT: SoftwareRequestsExport class MUST be modified to use FromCollection
        return Excel::download(new SoftwareRequestsExport($dataToExport), $filename);
    }


    // For Data Center Excel Export Functions
    public function exportDataCenterRequests(Request $request)
    {
        $filterDataCenterStatus = $request->query('data_center_status', 'All');

        // Reuse the query logic from index method
        $dataCenterQuery = DataCenter_Request::query();

        if (auth()->check()) {
            if (auth()->user()->role !== 'admin') {
                 $dataCenterQuery->where('Department', auth()->user()->department);
            }
        } else {
             // Not logged in, redirect or deny access
             return redirect()->route('login');
        }

        if ($filterDataCenterStatus !== 'All') {
            $dataCenterQuery->where('status', $filterDataCenterStatus);
        }

        // Apply ordering (same as index)
        $query = $dataCenterQuery->orderBy('id', 'desc');

        // [MODIFIED] Fetch all data first (like your example)
        $dataToExport = $query->get(); // <-- Get Collection

        // Generate filename based on filter
        $filename = 'data_center_requests';
        if ($filterDataCenterStatus !== 'All') {
             $filename .= '_' . strtolower(str_replace(' ', '_', $filterDataCenterStatus));
        }
         $filename .= '_' . now()->format('Ymd_His') . '.xlsx'; // Add timestamp

        // Use the Export Class - Pass the fetched COLLECTION ($dataToExport)
        // IMPORTANT: DataCenterRequestsExport class MUST be modified to use FromCollection
        return Excel::download(new DataCenterRequestsExport($dataToExport), $filename); 

    }

}
