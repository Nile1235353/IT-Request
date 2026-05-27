<?php

namespace App\Exports;

use App\Models\DataCenter_Request; // <-- Use correct model
use Maatwebsite\Excel\Concerns\FromCollection; 
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths; 
use Illuminate\Support\Collection; 

class DataCenterRequestsExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths
{
    protected $collection; 

    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->collection; 
    }

    /**
     * Define column widths.
     * @return array
     */
    public function columnWidths(): array
    {
        // Adjust widths as needed for Data Center columns
        return [
            'A' => 10, // ID
            'B' => 40, // Request Description
            'C' => 30, // Category
            'D' => 25, // Requester Name
            'E' => 20, // Department
            'F' => 15, // Location
            'G' => 15, // Employee ID
            'H' => 18, // Phone
            'I' => 30, // Comment (Remark)
            'J' => 20, // Date Logged (Created At)
            'K' => 15, // Status
            'L' => 20, // Date Completed (Updated At)
        ];
    }

    /**
    * @return array
    */
    public function headings(): array
    {
        // Define column headers matching the table and widths
        return [
            'ID',                   // A
            'Request Description',  // B
            'Category',             // C
            'Requester Name',       // D
            'Department',           // E
            'Location',             // F
            'Employee ID',          // G
            'Phone',                // H
            'Comment',              // I (Assuming Remark is Comment)
            'Date Logged',          // J (Assuming created_at)
            'Status',               // K
            'Date Completed',       // L (Assuming updated_at for Completed)
        ];
    }

     /**
     * Map data for each row.
     * @param mixed $request // Should be DataCenter_Request instance
     * @return array
     */
    public function map($request): array
    {
        // Map data from the DataCenter_Request model instance
        return [
            $request->id,
            $request->Request_Description, // Adjust field names if different in model
            $request->Issue_Category == 'Other' ? $request->Other_Category : $request->Issue_Category, // Handle 'Other' category
            $request->Requester_Name,
            $request->Department,
            $request->Location,
            $request->Employee_ID,
            $request->Requester_Phone,
            $request->Remark, 
            $request->created_at instanceof \Carbon\Carbon ? $request->created_at->format('Y-m-d H:i:s') : $request->created_at,
            $request->status,
            // Show updated_at only if status is Completed? Or always show last update? Showing always for now.
            $request->updated_at instanceof \Carbon\Carbon ? $request->updated_at->format('Y-m-d H:i:s') : $request->updated_at, 
        ];
    }
}
