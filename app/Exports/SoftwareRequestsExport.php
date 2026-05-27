<?php

namespace App\Exports;

use App\Models\Software_Request;
// use Maatwebsite\Excel\Concerns\FromQuery; // <-- Remove FromQuery or comment out
use Maatwebsite\Excel\Concerns\FromCollection; // <-- Use FromCollection
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // <-- Column auto-size အတွက်ဒါလေးထည့်ပါ။
// use Illuminate\Database\Eloquent\Builder; // <-- Remove Builder type hint if not used
use Illuminate\Support\Collection; // <-- Need Collection type hint for constructor

// Implement FromCollection
class SoftwareRequestsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $collection; // Property to hold the collection

    // Constructor accepts a Collection
    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    // Required method for FromCollection
    public function collection()
    {
        return $this->collection; // Return the collection passed from the controller
    }

    /**
    * @return array
    */
    public function headings(): array
    {
        // Define the column headers
        return [
            'Ticket ID',
            'Requester Name',
            'Email',
            'Department',
            'Employee ID',
            'Phone',
            'Location',
            'Request Date',
            'Start Date', // Assuming 'in_progress_date' is Start Date
            'Priority',
            'System',
            'Type',
            'Description',
            'Assignee',
            'Software Comment',
            'Testers',
            'Launched Date',
            'Job Done Date',
            'Job Close Date',
            'Status',
            'User Feedback',
            'Remark',
            'Created At',
            'Updated At',
        ];
    }

     /**
     * Map data for each row.
     * @param mixed $request // Type hint can be Software_Request if collection is guaranteed
     * @return array
     */
    public function map($request): array
    {
        // Map the data from the model instance to the columns
        return [
            $request->id,
            $request->requester_name,
            $request->requester_email,
            $request->department,
            $request->employee_id,
            $request->requester_phone,
            $request->location,
            $request->request_date,
            $request->in_progress_date, // Mapped to 'Start Date' heading
            $request->priority,
            $request->system,
            $request->type,
            $request->request_description,
            $request->assignee,
            $request->software_comment,
            $request->testers,
            $request->launched_date,
            $request->job_done_date,
            $request->job_close_date,
            $request->status,
            $request->user_feedback,
            $request->remark,
            // Format dates if they are Carbon instances, handle nulls
            $request->created_at instanceof \Carbon\Carbon ? $request->created_at->format('Y-m-d H:i:s') : $request->created_at,
            $request->updated_at instanceof \Carbon\Carbon ? $request->updated_at->format('Y-m-d H:i:s') : $request->updated_at,
        ];
    }
}

