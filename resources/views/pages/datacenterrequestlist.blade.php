{{-- ================================================================= --}}
{{-- 1. DATA CENTER TABS NAVIGATION (Server-Side) --}}
{{-- ================================================================= --}}
<div class="mb-4">
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-4 overflow-x-auto whitespace-nowrap" aria-label="Data Center Tabs" id="datacenter-status-tabs">
            
            {{-- Data Center Tabs (using $filterDataCenterStatus) --}}
            {{-- မှတ်ချက်: route('dashboard') သည် သင်၏ routes/web.php ရှိ Controller@index ကို ညွှန်းသော route name ဖြစ်ရမည်။ --}}
            <a href="{{ route('dashboard', request()->except(['datacenter_status', 'datacenter_page']) + ['datacenter_status' => 'All']) }}"
               class="datacenter-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               {{-- Controller မှ $filterDataCenterStatus variable ကို စစ်ဆေးပါ --}}
               @if(isset($filterDataCenterStatus) && $filterDataCenterStatus == 'All') 
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                All
            </a>
            
            <a href="{{ route('dashboard', request()->except(['datacenter_status', 'datacenter_page']) + ['datacenter_status' => 'Open']) }}"
               class="datacenter-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if(isset($filterDataCenterStatus) && $filterDataCenterStatus == 'Open')
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                Open
            </a>
            
            <a href="{{ route('dashboard', request()->except(['datacenter_status', 'datacenter_page']) + ['datacenter_status' => 'In Progress']) }}"
               class="datacenter-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if(isset($filterDataCenterStatus) && $filterDataCenterStatus == 'In Progress')
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                In Progress
            </a>
            
            <a href="{{ route('dashboard', request()->except(['datacenter_status', 'datacenter_page']) + ['datacenter_status' => 'Completed']) }}"
               class="datacenter-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if(isset($filterDataCenterStatus) && $filterDataCenterStatus == 'Completed')
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                Completed
            </a>
        </nav>
    </div>
</div>

{{-- ================================================================= --}}
{{-- 2. DATA CENTER REQUESTS TABLE --}}
{{-- ================================================================= --}}
<div class="bg-white p-6 md:p-8 rounded-2xl shadow-md border border-gray-200">
    {{-- Header with Export Button for Data Center --}}
    <div class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <h2 class="text-xl font-semibold text-gray-800 mb-2 sm:mb-0">Current Data Center Requests</h2>
        
        {{-- Export Button for Data Center --}}
        {{-- မှတ်ချက်: route('datacenter.requests.export') သည် သင်၏ routes/web.php ရှိ Controller@exportDataCenterRequests ကို ညွှန်းသော route name ဖြစ်ရမည်။ --}}
        <a href="{{ route('datacenter.requests.export', ['datacenter_status' => $filterDataCenterStatus]) }}" 
           class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-4 rounded-lg inline-flex items-center self-start sm:self-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export To Excel
        </a>
    </div>

    {{-- Data Center Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">ID</th>
                    {{-- Long Column: Request Description (min-w added) --}}
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[350px]">Request Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Requester Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Employee ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Phone</th>
                    {{-- Long Column: Comment (min-w added) --}}
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[250px]">Comment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Date Logged</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Date Completed</th>
                </tr>
            </thead>
            <tbody id="datacenter-requests-table-body" class="bg-white divide-y divide-gray-200">
                @forelse($datacenter_services as $service) 
                <tr>
                    {{-- ID --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->id }}</td>
                    
                    {{-- Request Description Inline Edit (Adjusted for controlled wrapping) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-normal break-words min-w-[350px]">
                        <div class="flex items-center space-x-2">
                            <span class="description-text">{{ $service->Request_Description }}</span>
                            <form action="{{ route('requests.DataCenterUpdateDescription', $service->id) }}" method="POST" class="inline-block hidden description-form w-full">
                                @csrf
                                @method('PUT')
                                <textarea name="Request_Description" class="border rounded px-2 py-1 text-sm w-80 h-20" rows="3"
                                    onkeydown="if(event.key==='Enter'){this.form.submit(); return false;}">{{ $service->Request_Description }}</textarea>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-btn p-0"> 
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                    
                    {{-- Category Inline Edit (whitespace-nowrap added) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <span class="category-text">{{ $service->Issue_Category }}</span>
                            <form action="{{ route('requests.DataCenterUpdateCategory', $service->id) }}" method="POST" class="inline-block hidden category-form w-full">
                                @csrf
                                @method('PUT')
                                <select name="Issue_Category" class="border rounded px-2 py-1 text-sm w-full">
                                    <option value="">Select Category</option>
                                    <option value="datacenterCancel" {{ $service->Issue_Category == 'datacenterCancel' ? 'selected' : '' }}>Data Center Doc Cancel Request</option>
                                    <option value="operationCancel" {{ $service->Issue_Category == 'operationCancel' ? 'selected' : '' }}>Operation Doc Cancel Request</option>
                                    <option value="customerCancel" {{ $service->Issue_Category == 'customerCancel' ? 'selected' : '' }}>Customer Doc Cancel Request</option>
                                    <option value="printSSCC" {{ $service->Issue_Category == 'printSSCC' ? 'selected' : '' }}>Print SSCC</option>
                                    <option value="Other" {{ $service->Issue_Category == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <input type="text" name="Other_Category" placeholder="Please specify..." 
                                        value="{{ $service->Issue_Category == 'Other' ? $service->Other_Category : '' }}" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 {{ $service->Issue_Category == 'Other' ? '' : 'hidden' }}">
                                <span class="text-red-500 text-xs hidden other-category-error mt-1">Please specify the category.</span>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-category-btn p-0"> 
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                    
                    {{-- Requester Name --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Requester_Name }}</td>
                    
                    {{-- Department --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Department }}</td>
                    
                    {{-- Location --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Location }}</td>
                    
                    {{-- Employee ID --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Employee_ID }}</td>
                    
                    {{-- Phone --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Requester_Phone }}</td>
                    
                    {{-- Remark/Comment Inline Edit (Adjusted for controlled wrapping and removed inline style) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-normal break-words min-w-[250px]">
                        <div class="flex items-center space-x-2">
                            <span class="remark-text block">{{ $service->Remark }}</span>
                            <form action="{{ route('requests.DataCenterUpdateRemark', $service->id) }}" method="POST" class="inline-block hidden remark-form w-full">
                                @csrf
                                @method('PUT')
                                <textarea name="Remark" class="border rounded px-2 py-1 text-sm w-full h-20" rows="1"
                                    onkeydown="if(event.key==='Enter'){this.form.submit(); return false;}">{{ $service->Remark }}</textarea>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-remark-btn p-0"> 
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                    
                    {{-- Date Logged --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->created_at }}</td>
                    
                    {{-- Status Update Form (whitespace-nowrap added) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        <form action="{{ route('requests.dataCenterStatus', $service->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status"
                                    class="datacenter-status-select rounded-md border-gray-300 text-sm px-2 py-1
                                    @if($service->status == 'Open') bg-blue-100 text-blue-800
                                    @elseif($service->status == 'In Progress') bg-amber-100 text-amber-800
                                    @elseif($service->status == 'Completed') bg-green-100 text-green-800
                                    @endif"
                                    onchange="this.form.submit()">
                                <option value="Open" {{ $service->status == 'Open' ? 'selected' : '' }}>Open</option>
                                <option value="In Progress" {{ $service->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $service->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </form>
                    </td>
                    
                    {{-- Date Completed --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->updated_at }}</td>
                </tr>
                @empty
                <tr>
                    {{-- Colspan is 12 (number of header columns) --}}
                    <td colspan="12" class="px-6 py-12 text-center text-gray-500"> 
                        @if(isset($filterDataCenterStatus) && $filterDataCenterStatus !== 'All') 
                            No data center requests found with status "{{ $filterDataCenterStatus }}".
                        @else
                            No data center requests found.
                        @endif
                    </td>
                </tr>
                @endforelse 
            </tbody>
        </table>
    </div>

    {{-- Data Center Pagination --}}
      <div class="mt-4 pagination-container-datacenter">
          {{ $datacenter_services->links() }} 
      </div>
    </div>

{{-- ================================================================= --}}
{{-- 4. MODALS - REMOVED (Software modals were here) --}}
{{-- ================================================================= --}}


{{-- ================================================================= --}}
{{-- 5. SCRIPT (DC Inline Edits Only) --}}
{{-- ================================================================= --}}
<script>
// ===============================================
// Main DOMContentLoaded Listener (DC Inline Edits Only)
// ===============================================
document.addEventListener('DOMContentLoaded', function() {
    
    // --- Inline Edit Logic for Data Center Description, Category, Remark ---
    const dcTableBody = document.getElementById('datacenter-requests-table-body'); 

    if (dcTableBody) {
        // Data Center Request Description Inline Edit
        dcTableBody.addEventListener('click', function(event) {
            const editBtn = event.target.closest('.edit-btn'); 
            if (editBtn) {
                const td = editBtn.closest('td');
                // Toggle visibility
                const textSpan = td.querySelector('.description-text');
                const form = td.querySelector('.description-form');
                const isFormHidden = form.classList.contains('hidden');
                
                // If form is currently hidden, show it and hide text
                textSpan.classList.toggle('hidden', isFormHidden);
                form.classList.toggle('hidden', !isFormHidden);

                if (!isFormHidden) { // If form is now visible
                     // Hide other potentially open edit forms in the same row
                     const row = td.closest('tr');
                     row.querySelectorAll('.category-form:not(.hidden), .remark-form:not(.hidden)').forEach(openForm => {
                         openForm.classList.add('hidden');
                         const openText = openForm.closest('td').querySelector('.category-text, .remark-text');
                         if(openText) openText.classList.remove('hidden');
                     });
                    form.querySelector('textarea').focus();
                } 
            }
        });

        // Data Center Category Inline Edit (with 'Other' handling)
        dcTableBody.addEventListener('click', function(event) {
             const editCategoryBtn = event.target.closest('.edit-category-btn'); 
             if(editCategoryBtn) {
                const container = editCategoryBtn.closest('td');
                const form = container.querySelector('.category-form');
                const select = form.querySelector('select[name="Issue_Category"]');
                const otherInput = form.querySelector('input[name="Other_Category"]');
                const errorSpan = form.querySelector('.other-category-error'); 
                const textSpan = container.querySelector('.category-text');
                const isFormHidden = form.classList.contains('hidden');

                // Toggle visibility
                textSpan.classList.toggle('hidden', isFormHidden);
                form.classList.toggle('hidden', !isFormHidden);
                
                if (!isFormHidden) { // If form is now visible
                    // Hide other potentially open edit forms in the same row
                     const row = container.closest('tr');
                     row.querySelectorAll('.description-form:not(.hidden), .remark-form:not(.hidden)').forEach(openForm => {
                         openForm.classList.add('hidden');
                         const openText = openForm.closest('td').querySelector('.description-text, .remark-text');
                          if(openText) openText.classList.remove('hidden');
                     });

                    select.focus();
                    
                    // --- Event Handlers ---
                    // Using function expressions assigned to properties
                    select.onchange = function() { 
                        if (this.value === 'Other') {
                            otherInput.classList.remove('hidden');
                            otherInput.focus();
                            errorSpan.classList.add('hidden'); 
                        } else {
                            otherInput.classList.add('hidden');
                            errorSpan.classList.add('hidden'); 
                            form.submit();
                        }
                    };
    
                    otherInput.onkeydown = function(e) { 
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            if (otherInput.value.trim() !== '') {
                                errorSpan.classList.add('hidden'); 
                                form.submit();
                            } else {
                                errorSpan.classList.remove('hidden'); 
                                otherInput.focus();
                            }
                        }
                    };
                    // --- End Event Handlers ---

                } else { // If form is now hidden
                     // Remove listeners if form is hidden to prevent potential memory leaks (optional but good practice)
                    // select.onchange = null;
                    // otherInput.onkeydown = null;
                }
             }
         });


        // Data Center Remark Inline Edit
        dcTableBody.addEventListener('click', function(event) {
            const editRemarkBtn = event.target.closest('.edit-remark-btn'); 
            if (editRemarkBtn) {
                const td = editRemarkBtn.closest('td');
                const textSpan = td.querySelector('.remark-text');
                const form = td.querySelector('.remark-form');
                const isFormHidden = form.classList.contains('hidden');

                 // Toggle visibility
                textSpan.classList.toggle('hidden', isFormHidden);
                form.classList.toggle('hidden', !isFormHidden);

                if (!isFormHidden) { // If form is now visible
                     // Hide other potentially open edit forms in the same row
                     const row = td.closest('tr');
                      row.querySelectorAll('.description-form:not(.hidden), .category-form:not(.hidden)').forEach(openForm => {
                         openForm.classList.add('hidden');
                          const openText = openForm.closest('td').querySelector('.description-text, .category-text');
                           if(openText) openText.classList.remove('hidden');
                     });
                    form.querySelector('textarea').focus();
                }
            }
        });

        // Add event listener to close forms when clicking outside
         document.addEventListener('click', function(event) {
             // Check if the click is outside ANY inline edit form area within the dcTableBody
             if (!event.target.closest('#datacenter-requests-table-body td > div') || event.target.closest('.edit-btn, .edit-category-btn, .edit-remark-btn')) {
                  // If click is outside the TD content div OR on an edit button, do nothing here
                 return;
             }
             
             // If click is inside a TD but not on an input/select/button within an active form
             if(event.target.closest('td') && !event.target.closest('.description-form:not(.hidden), .category-form:not(.hidden), .remark-form:not(.hidden)')){
                 // Close all open forms in the table
                 dcTableBody.querySelectorAll('.description-form:not(.hidden), .category-form:not(.hidden), .remark-form:not(.hidden)').forEach(openForm => {
                    openForm.classList.add('hidden');
                     const textSpan = openForm.closest('td').querySelector('.description-text, .category-text, .remark-text');
                     if (textSpan) {
                         textSpan.classList.remove('hidden');
                     }
                 });
             }
         });
    }
});
</script>


