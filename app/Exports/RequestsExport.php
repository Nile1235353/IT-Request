<?php

namespace App\Exports;

// သင့် Model ကို မှန်ကန်အောင် import လုပ်ပါ။ ဥပမာ - App\Models\Service
use App\Models\It_Request; 
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // <-- Column auto-size အတွက်ဒါလေးထည့်ပါ။

/**
 * ဒီ Export class က data collection ကို လက်ခံပြီး၊
 * ခေါင်းစဉ် (Headings) တွေနဲ့ data mapping (Map) တွေကို သတ်မှတ်ပေးပါတယ်။
 */
class RequestsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $requests;

    /**
     * Constructor မှာ Controller ကနေ filter လုပ်ပြီးသား data collection ကို လက်ခံရယူပါ။
     *
     * @param Collection $requests Filter လုပ်ထားသော Service request များ
     */
    public function __construct(Collection $requests)
    {
        $this->requests = $requests;
    }

    /**
     * Excel file ထဲမှာ ထည့်မယ့် data collection ကို ပြန်ပေးပါ။
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->requests;
    }

    /**
     * Excel file ရဲ့ ပထမဆုံး row (ခေါင်းစဉ်) အတွက် array ကို သတ်မှတ်ပါ။
     *
     * @return array
     */
    public function headings(): array
    {
        // Blade file ထဲက table header များနှင့် ကိုက်ညီအောင် စီပါ။
        return [
            'ID',
            'Request Description',
            'Category',
            'Requester Name',
            'Department',
            'Location',
            'Employee ID',
            'Phone',
            'IT Officer',
            'Comment',
            'Date Logged',     // created_at
            'Status',
            'Date Completed', // updated_at
        ];
    }

    /**
     * Data collection ထဲက item တစ်ခုချင်းစီ (row) ကို Excel row တစ်ခုဖြစ်အောင် ပြောင်းလဲ သတ်မှတ်ပါ။
     *
     * @param mixed $request (ဒါက Service model instance တစ်ခု ဖြစ်ပါလိမ့်မယ်)
     * @return array
     */
    public function map($request): array
    {
        // $request ဆိုတာ $this->requests collection ထဲက Service model တစ်ခုစီပါ။
        return [
            $request->id,
            $request->Request_Description,
            $request->Issue_Category,
            $request->Requester_Name,
            $request->Department,
            $request->location,
            $request->Employee_ID,
            $request->Requester_Phone,
            $request->IT_Officer,
            $request->Remark,
            
            // Carbon date instance ကို format ပြောင်းပြီးမှ ထည့်ပါ။
            // null ဖြစ်နေခဲ့ရင် error မတက်အောင် check လုပ်ပါ။
            $request->created_at ? $request->created_at->format('Y-m-d H:i:s') : '',
            
            $request->status,
            
            // Status က 'Completed' ဖြစ်မှ updated_at ကို 'Date Completed' အဖြစ်ပြပါ။
            // မဟုတ်ရင် 'N/A' (သို့မဟုတ်) လွတ်ထားပါ။
            $request->status == 'Completed' ? ($request->updated_at ? $request->updated_at->format('Y-m-d H:i:s') : 'N/A') : 'N/A',
        ];
    }
}