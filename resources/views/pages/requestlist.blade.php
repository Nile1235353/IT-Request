{{-- ================================================================= --}}
{{-- 1. TABS NAVIGATION (SERVER-SIDE LINKS) --}}
{{-- ================================================================= --}}
<div class="mb-4">
    <div class="border-b border-gray-200">
        {{-- 
            မှတ်ချက်: 
            အောက်ပါ route() မှာ 'dashboard' ကို အသုံးပြုထားပါတယ်။ 
            သင်၏ routes/web.php မှာ EventsController@index အတွက် သတ်မှတ်ထားတဲ့ 
            route name ကို သေချာပြန်စစ်ပြီး လိုအပ်လျှင် ပြင်ဆင်ပါ။
        --}}
        <nav class="-mb-px flex space-x-4 overflow-x-auto whitespace-nowrap" aria-label="Tabs">
            
            {{-- All Tab --}}
            <a href="{{ route('dashboard', ['status' => 'All']) }}"
               class="status-tab px-4 py-3 text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if($filterStatus == 'All')
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                All
            </a>
            
            {{-- Open Tab --}}
            <a href="{{ route('dashboard', ['status' => 'Open']) }}"
               class="status-tab px-4 py-3 text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if($filterStatus == 'Open')
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                Open
            </a>
            
            {{-- In Progress Tab --}}
            <a href="{{ route('dashboard', ['status' => 'In Progress']) }}"
               class="status-tab px-4 py-3 text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if($filterStatus == 'In Progress')
                   border-indigo-500 text-indigo-600
               @else
                   border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300
               @endif">
                In Progress
            </a>
            
            {{-- Completed Tab --}}
            <a href="{{ route('dashboard', ['status' => 'Completed']) }}"
               class="status-tab px-4 py-3 text-sm font-medium border-b-2 rounded-t-md flex-shrink-0
               @if($filterStatus == 'Completed')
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
{{-- 2. REQUESTS TABLE --}}
{{-- ================================================================= --}}
<div class="bg-white p-6 md:p-8 rounded-2xl shadow-md border border-gray-200">
    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Current Hardware Requests</h2>

        {{-- ✅ MODIFICATION: Export link ကို server-side မှာတင် filter status ထည့်ပေးပါ။ --}}
        <a id="export-excel-btn"
           href="{{ route('requests.export', ['status' => $filterStatus == 'All' ? null : $filterStatus]) }}"
           class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-4 rounded-lg inline-flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export to Excel
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 ">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[350px]">Request Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Requester Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Employee ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">IT Officer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">Comment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Date Logged</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Date Completed</th>
                </tr>
            </thead>
            <tbody id="requests-table-body" class="bg-white divide-y divide-gray-200">
                @forelse($services as $service)
                <tr>
                    {{-- ID (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->id }}</td>

                    {{-- Request Description (Long, controlled wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-normal break-words min-w-[350px]">
                        <div class="flex items-center space-x-2">
                            <span class="description-text">{{ $service->Request_Description }}</span>
                            <form action="{{ route('requests.updateDescription', $service->id) }}" method="POST" class="inline-block hidden description-form w-full">
                                @csrf
                                @method('PUT')
                                <textarea name="Request_Description" class="border rounded px-2 py-1 text-sm w-80 h-20"
                                    onkeydown="if(event.key==='Enter'){this.form.submit(); return false;}">{{ $service->Request_Description }}</textarea>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-des-btn p-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>

                    {{-- Category (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <span class="category-text">{{ $service->Issue_Category }}</span>
                            <form action="{{ route('requests.updateCategory', $service->id) }}" method="POST" class="inline-block hidden category-form w-full">
                                @csrf
                                @method('PUT')
                                <select name="Issue_Category" class="border rounded px-2 py-1 text-sm w-full">
                                    <option value="">Select Category</option>
                                    <optgroup label="Hardware Issues">
                                        <option {{ $service->Issue_Category=='Slow Performance' ? 'selected' : '' }}>Slow Performance</option>
                                        <option {{ $service->Issue_Category=='No Power' ? 'selected' : '' }}>No Power</option>
                                        <option {{ $service->Issue_Category=='Keyboard / Mouse Issues' ? 'selected' : '' }}>Keyboard / Mouse Issues</option>
                                        <option {{ $service->Issue_Category=='Monitor Issues' ? 'selected' : '' }}>Monitor Issues</option>
                                    </optgroup>
                                    <optgroup label="Software Issues">
                                        <option {{ $service->Issue_Category=='Windows Activate' ? 'selected' : '' }}>Windows Activate</option>
                                        <option {{ $service->Issue_Category=='Microsoft Office Activate' ? 'selected' : '' }}>Microsoft Office Activate</option>
                                        <option {{ $service->Issue_Category=='Viber Issues' ? 'selected' : '' }}>Viber Issues</option>
                                        <option {{ $service->Issue_Category=='Web Browser Issues' ? 'selected' : '' }}>Web Browser Issues</option>
                                        <option {{ $service->Issue_Category=='Team Issues' ? 'selected' : '' }}>Team Issues</option>
                                        <option {{ $service->Issue_Category=='Outlook Issues' ? 'selected' : '' }}>Outlook Issues</option>
                                        <option {{ $service->Issue_Category=='Microsoft Office Issues' ? 'selected' : '' }}>Microsoft Office Issues</option>
                                    </optgroup>
                                    <optgroup label="Printer / Scanner">
                                        <option {{ $service->Issue_Category=='Unable to Print / Scan' ? 'selected' : '' }}>Unable to Print / Scan</option>
                                        <option {{ $service->Issue_Category=='Printer / Scanner connection issue' ? 'selected' : '' }}>Printer / Scanner connection issue</option>
                                        <option {{ $service->Issue_Category=='Paper Jam' ? 'selected' : '' }}>Paper Jam</option>
                                        <option {{ $service->Issue_Category=='Toner / Ink Replacement' ? 'selected' : '' }}>Toner / Ink Replacement</option>
                                    </optgroup>
                                    <optgroup label="Internet / WiFi">
                                        <option {{ $service->Issue_Category=='No Internet Connection' ? 'selected' : '' }}>No Internet Connection</option>
                                        <option {{ $service->Issue_Category=='Slow Internet Speed' ? 'selected' : '' }}>Slow Internet Speed</option>
                                        <option {{ $service->Issue_Category=='Unable to Connect to Wi-Fi' ? 'selected' : '' }}>Unable to Connect to Wi-Fi</option>
                                        <option {{ $service->Issue_Category=='Weak Wi-Fi Signal' ? 'selected' : '' }}>Weak Wi-Fi Signal</option>
                                    </optgroup>
                                    <optgroup label="Service Request">
                                        <option {{ $service->Issue_Category=='New Hardware Request' ? 'selected' : '' }}>New Hardware Request</option>
                                        <option {{ $service->Issue_Category=='New Software Installation Request' ? 'selected' : '' }}>New Software Installation Request</option>
                                    </optgroup>
                                    <option value="Other">Other</option>
                                </select>
                                <input type="text" name="Other_Category" placeholder="Please specify..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 hidden">
                                <span class="text-red-500 text-xs hidden other-category-error mt-1">Please specify the category.</span>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-category-btn p-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>

                    {{-- Requester Name (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Requester_Name }}</td>

                    {{-- Department (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Department }}</td>

                    {{-- Location (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <span class="location-text">{{ $service->location }}</span>
                            <form action="{{ route('requests.updateLocation', $service->id) }}" method="POST" class="inline-block hidden location-form w-full">
                                @csrf
                                @method('PUT')
                                <select name="Location" class="border rounded px-2 py-1 text-sm w-full" onchange="this.form.submit()">
                                    <option value="Yangon" {{ $service->location=='Yangon' ? 'selected' : '' }}>Yangon</option>
                                    <option value="Mandalay" {{ $service->location=='Mandalay' ? 'selected' : '' }}>Mandalay</option>
                                </select>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-location-btn p-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>

                    {{-- Employee ID (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Employee_ID }}</td>

                    {{-- Phone (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->Requester_Phone }}</td>

                    {{-- IT Officer (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->IT_Officer }}</td>

                    {{-- Comment (Long, controlled wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-normal break-words min-w-[200px]">
                        <div class="flex items-center space-x-2">
                            <span class="comment-text">{{ $service->Remark }}</span>
                            <form action="{{ route('requests.updateRemark', $service->id) }}" method="POST" class="inline-block hidden comment-form w-full">
                                @csrf
                                @method('PUT')
                                <input type="text" name="Remark" value="{{ $service->Remark }}" class="border rounded px-2 py-1 text-sm w-full"
                                    onkeydown="if(event.key==='Enter'){this.form.submit(); return false;}">
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-remark-btn p-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                                </svg>
                            </button>
                        </div>
                    </td>

                    {{-- Date Logged (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->created_at }}</td>

                    {{-- Status (Short, no wrap) --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('requests.updateStatus', $service->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status"
                                data-request-id="{{ $service->id }}"
                                data-original-status="{{ $service->status }}"
                                class="status-select rounded-md border-gray-300 text-sm px-2 py-1
                                @if($service->status=='Open') bg-blue-100 text-blue-800
                                @elseif($service->status=='In Progress') bg-amber-100 text-amber-800
                                @elseif($service->status=='Completed') bg-green-100 text-green-800
                                @endif">
                                    <option value="Open" {{ $service->status=='Open' ? 'selected' : '' }}>Open</option>
                                    <option value="In Progress" {{ $service->status=='In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ $service->status=='Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </form>
                    </td>

                    {{-- Date Completed (Short, no wrap) --}}
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $service->updated_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="13" class="px-6 py-12 text-center text-gray-500">
                        @if(isset($filterStatus) && $filterStatus !== 'All')
                            No requests found with status "{{ $filterStatus }}".
                        @else
                            No requests found.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ================================================================= --}}
    {{-- 3. PAGINATION CONTAINER --}}
    {{-- ================================================================= --}}
    <div class="mt-6 pagination-container">
        {{-- 
            ဒါက အခု filter (ဥပမာ status=Open) နဲ့ အလုပ်လုပ်ပါပြီ
            Controller က withQueryString() ကြောင့်ပါ။ 
        --}}
        {{ $services->links() }}
    </div>
</div>

{{-- ================================================================= --}}
{{-- 4. (EXISTING) MODAL --}}
{{-- ================================================================= --}}
<div id="assign-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    {{-- (Modal HTML remains the same) --}}
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Assign Request</h3>
            <div class="mt-2 px-7 py-3">
                <form id="assign-form" action="" method="POST" class="text-left">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="it-officer" class="block text-sm font-medium text-gray-700">Assign to IT Officer</label>
                        <select id="it-officer" name="IT_Officer" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                            <option value="">Select an Officer</option>
                            @isset($it_officers)
                                @foreach($it_officers as $officer)
                                    <option value="{{ $officer->name }}">{{ $officer->name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="assign-comment" class="block text-sm font-medium text-gray-700">Comment</label>
                        <textarea id="assign-comment" name="Remark" rows="3" placeholder="Add a comment for the user..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" Required></textarea>
                    </div>

                    <div class="items-center px-4 py-3 space-y-2">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            Assign and Set to In Progress
                        </button>
                         <button id="close-modal-btn" type="button" class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


{{-- ================================================================= --}}
{{-- 5. SCRIPT (Client-side filtering ကို ဖယ်ထုတ်ပြီး) --}}
{{-- ================================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.getElementById('requests-table-body');
    const modal = document.getElementById('assign-modal');
    const assignForm = document.getElementById('assign-form');
    const closeModalBtn = document.getElementById('close-modal-btn');

    // ===============================================
    // Section 1: All CLICK based inline edits
    // ===============================================
    if (tableBody) {
        tableBody.addEventListener('click', function(event) {
            // --- Request Description Edit ---
            const editBtn = event.target.closest('.edit-des-btn');
            if (editBtn) {
                const td = editBtn.closest('td');
                td.querySelector('.description-text').classList.toggle('hidden');
                const form = td.querySelector('.description-form');
                form.classList.toggle('hidden');
                if (!form.classList.contains('hidden')) form.querySelector('textarea').focus();
                return;
            }

            // --- Remark/Comment Edit ---
            const editRemarkBtn = event.target.closest('.edit-remark-btn');
            if (editRemarkBtn) {
                const td = editRemarkBtn.closest('td');
                td.querySelector('.comment-text').classList.toggle('hidden');
                const form = td.querySelector('.comment-form');
                form.classList.toggle('hidden');
                if (!form.classList.contains('hidden')) form.querySelector('input').focus();
                return;
            }

            // --- Location Edit ---
            const editLocationBtn = event.target.closest('.edit-location-btn');
            if (editLocationBtn) {
                const td = editLocationBtn.closest('td');
                td.querySelector('.location-text').classList.add('hidden');
                const form = td.querySelector('.location-form');
                form.classList.remove('hidden');
                form.querySelector('select').focus();
                return;
            }

            // --- Category Edit ---
            const editCategoryBtn = event.target.closest('.edit-category-btn');
            if (editCategoryBtn) {
                const container = editCategoryBtn.closest('td');
                container.querySelector('.category-text').classList.add('hidden');
                const form = container.querySelector('.category-form');
                form.classList.remove('hidden');
                form.querySelector('select[name="Issue_Category"]').focus();
            }
        });

        // =========================================================
        // Section 2: All CHANGE based events (Category & Status)
        // =========================================================
        tableBody.addEventListener('change', function(event) {
            const select = event.target;

            // --- Logic for Issue Category Change ---
            if (select.name === 'Issue_Category') {
                const form = select.closest('.category-form');
                const otherInput = form.querySelector('input[name="Other_Category"]');
                const errorSpan = form.querySelector('.other-category-error');
                if (select.value === 'Other') {
                    otherInput.classList.remove('hidden');
                    otherInput.focus();
                } else {
                    otherInput.classList.add('hidden');
                    errorSpan.classList.add('hidden');
                    form.submit();
                }
            }

            // --- Logic for Status Change ---
            if (select.matches('.status-select')) {
                const originalForm = select.closest('form');

                if (select.value === 'In Progress') {
                    event.preventDefault();
                    const requestId = select.dataset.requestId;
                    const updateUrl = `{{ url('requests') }}/${requestId}/assign`;
                    assignForm.action = updateUrl;
                    if(modal) modal.classList.remove('hidden');
                } else {
                    originalForm.submit();
                }
            }
        });

        // ===============================================
        // Section 3: All KEYDOWN based events
        // ===============================================
        tableBody.addEventListener('keydown', function(event) {
            const input = event.target;
            if (input.name === 'Other_Category' && event.key === 'Enter') {
                event.preventDefault();
                const form = input.closest('.category-form');
                const errorSpan = form.querySelector('.other-category-error');
                if (input.value.trim() !== '') {
                    errorSpan.classList.add('hidden');
                    form.submit();
                } else {
                    errorSpan.classList.remove('hidden');
                    input.focus();
                }
            }
        });
    }

    // ===============================================
    // Section 4: Modal Specific Listeners
    // ===============================================
    if (modal) {
        closeModalBtn.addEventListener('click', function() {
            modal.classList.add('hidden');
            const requestId = assignForm.action.split('/').slice(-2, -1)[0];
            const statusSelect = document.querySelector(`select[data-request-id='${requestId}']`);
            if (statusSelect) {
                statusSelect.value = statusSelect.dataset.originalStatus;
            }
            assignForm.reset();
        });

        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModalBtn.click();
            }
        });
    }

    // ===============================================
    // Section 5: CLIENT-SIDE TAB FILTERING LOGIC
    // ===============================================
    // 
    // ဤအပိုင်းကို လုံးဝ ဖယ်ရှားလိုက်ပါပြီ။
    // Filtering အားလုံးကို Server-Side (Controller) မှ 
    // page load လုပ်ချိန်တွင် တခါတည်း လုပ်ဆောင်သွားမည် ဖြစ်သည်။
    //
    
});
</script>
