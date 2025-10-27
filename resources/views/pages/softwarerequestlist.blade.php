{{-- ================================================================= --}}
{{-- 1. (NEW) SOFTWARE TABS NAVIGATION (Client-Side) --}}
{{-- ================================================================= --}}
<div class="mb-4">
    <div class="border-b border-gray-200">
        {{-- Responsive Scroll --}}
        <nav class="-mb-px flex space-x-4 overflow-x-auto whitespace-nowrap" aria-label="Software Tabs" id="software-status-tabs">
            <a href="#" data-status="All"
               class="software-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md border-indigo-500 text-indigo-600 flex-shrink-0">
                All
            </a>
            <a href="#" data-status="Open"
               class="software-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 flex-shrink-0">
                Open
            </a>
            <a href="#" data-status="In Progress"
               class="software-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 flex-shrink-0">
                In Progress
            </a>
            <a href="#" data-status="Job Done"
               class="software-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 flex-shrink-0">
                Job Done
            </a>
            <a href="#" data-status="Launched"
               class="software-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 flex-shrink-0">
                Launched
            </a>
            <a href="#" data-status="Completed"
               class="software-status-tab px-4 py-3 whitespace-nowrap text-sm font-medium border-b-2 rounded-t-md border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 flex-shrink-0">
                Completed
            </a>
        </nav>
    </div>
</div>

{{-- ================================================================= --}}
{{-- 2. (EXISTING) SOFTWARE REQUESTS TABLE --}}
{{-- ================================================================= --}}
<div class="bg-white p-6 md:p-8 rounded-2xl shadow-md border border-gray-200">
  <h2 class="text-xl font-semibold text-gray-800 mb-4">Current Software Requests</h2>
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Ticket ID</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Requester Name</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Email</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Department</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Phone</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Location</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Request Date</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Priority</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">System</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Type</th>
          <!-- <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Issue Category</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Other Category</th> -->
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Description</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Assignee</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Software Comment</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Testers</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Launched Date</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Job Done Date</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Job Close Date</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">User Feedback</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Remark</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Created At</th>
          <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Updated At</th>
        </tr>
      </thead>
      {{-- ✅ Added id="software-requests-table-body" --}}
      <tbody id="software-requests-table-body" class="bg-white divide-y divide-gray-200">
        @forelse($software_services as $service) {{-- Use @forelse --}}
        <tr>
          <td class="px-4 py-2">{{ $service->id }}</td>
          <td class="px-4 py-2">{{ $service->requester_name }}</td>
          <td class="px-4 py-2">{{ $service->requester_email }}</td>
          <td class="px-4 py-2">{{ $service->department }}</td>
          <td class="px-4 py-2">{{ $service->employee_id }}</td>
          <td class="px-4 py-2">{{ $service->requester_phone }}</td>
          <td class="px-4 py-2">{{ $service->location }}</td>
          <td class="px-4 py-2">{{ $service->request_date }}</td>
          <td class="px-4 py-2">{{ $service->in_progress_date }}</td>
          <td class="px-4 py-2">{{ $service->priority }}</td>
          <td class="px-4 py-2">{{ $service->system }}</td>
          <td class="px-4 py-2">{{ $service->type }}</td>
          <!-- <td class="px-4 py-2">{{ $service->issue_category }}</td>
          <td class="px-4 py-2">{{ $service->other_category }}</td> -->
          <td class="px-4 py-2">{{ $service->request_description }}</td>
          <td class="px-4 py-2">{{ $service->assignee }}</td>
          <td class="px-4 py-2">{{ $service->software_comment }}</td>
          <td class="px-4 py-2">{{ $service->testers }}</td>
          <td class="px-4 py-2">{{ $service->launched_date }}</td>
          <td class="px-4 py-2">{{ $service->job_done_date }}</td>
          <td class="px-4 py-2">{{ $service->job_close_date }}</td>
          <td class="px-4 py-2">
            <form action="{{ route('requests.softwareStatus', $service->id) }}" method="POST">
              @csrf
              @method('PUT')
              {{-- ✅ Added class="software-status-select" --}}
              <select name="status"
                      class="software-status-select rounded-md border-gray-300 text-sm px-2 py-1
                      @if($service->status == 'Open') bg-blue-100 text-blue-800
                      @elseif($service->status == 'In Progress') bg-amber-100 text-amber-800
                      @elseif($service->status == 'Job Done') bg-green-600 text-white
                      @elseif($service->status == 'Launched') bg-indigo-500 text-white
                      @elseif($service->status == 'Completed') bg-green-100 text-green-800
                      @endif"
                      onchange="handleStatusChange(this, {{ $service->id }})">
                <option value="Open" {{ $service->status == 'Open' ? 'selected' : '' }}>Open</option>
                <option value="In Progress" {{ $service->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Job Done" {{ $service->status == 'Job Done' ? 'selected' : '' }}>Job Done</option>
                <option value="Launched" {{ $service->status == 'Launched' ? 'selected' : '' }}>Launched</option>
                <option value="Completed" {{ $service->status == 'Completed' ? 'selected' : '' }}>Completed</option>
              </select>
            </form>
          </td>
          <td class="px-4 py-2">{{ $service->user_feedback }}</td>
          <td class="px-4 py-2">{{ $service->remark }}</td>
          <td class="px-4 py-2">{{ $service->created_at }}</td>
          <td class="px-4 py-2">{{ $service->updated_at }}</td>
        </tr>
        @empty
        <tr>
            {{-- ✅ Updated colspan --}}
            <td colspan="24" class="px-6 py-12 text-center text-gray-500">
                No software requests found on this page.
            </td>
        </tr>
        @endforelse {{-- Use @endforelse --}}
      </tbody>
    </table>
  </div>

  {{-- ================================================================= --}}
  {{-- 3. (NEW) SOFTWARE PAGINATION CONTAINER --}}
  {{-- ================================================================= --}}
  <div class="mt-4 pagination-container-software">
    {{ $software_services->links() }}
  </div>
</div>

{{-- ================================================================= --}}
{{-- 4. (EXISTING) MODALS --}}
{{-- ================================================================= --}}

<!-- Modal -->
<div id="inProgressModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
    <h3 class="text-lg font-semibold mb-4">Set In Progress Details</h3>

    <form id="inProgressForm" method="POST">
      @csrf
      @method('PUT')

      <!-- In Progress Date (readonly, auto today) -->
      <div class="mb-3">
        <label class="block text-sm font-medium">In Progress Date</label>
        <input type="datetime-local" name="in_progress_date"
               value="{{ now()->format('Y-m-d\TH:i') }}"
               class="w-full border rounded p-2 bg-gray-100" readonly>
      </div>

      <!-- Assignee (readonly, login user) -->
      <div class="mb-3">
        <label class="block text-sm font-medium">Assignee</label>
        <input type="text" name="assignee"
               value="{{ auth()->user()->name }}"
               class="w-full border rounded p-2 bg-gray-100" readonly>
      </div>

      <!-- Priority -->
      <div class="mb-3">
        <label class="block text-sm font-medium">Priority</label>
        <select name="priority" class="w-full border rounded p-2">
          <option value="Low">Low</option>
          <option value="Medium">Medium</option>
          <option value="High">High</option>
        </select>
      </div>

      <!-- Software Team's Comment -->
      <div class="mb-3">
        <label class="block text-sm font-medium">Software Team's Comment</label>
        <textarea name="software_comment" class="w-full border rounded p-2" rows="3"></textarea>
      </div>

      <!-- Hidden field for status -->
      <input type="hidden" name="status" value="In Progress">

      <div class="flex justify-end space-x-2">
        <button type="button" onclick="closeAllModals()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded">Save</button>
      </div>

    </form>
  </div>
</div>

<!--Launched Modal -->
<div id="launchedModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-semibold mb-4 text-indigo-700">Set Launched Details</h3>
        <form id="launchedForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Launched">

            <div class="mb-3">
                <label class="block text-sm font-medium">Launched Date</label>
                <input type="datetime-local" name="launched_date"
                       value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full border rounded p-2 bg-gray-100" readonly>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Testers (e.g., U Aye, Daw Mya)</label>
                <input type="text" name="testers" class="w-full border rounded p-2" required>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeAllModals()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Save & Launch</button>
            </div>
        </form>
    </div>
</div>

<!--Job Done Modal -->
<div id="jobDoneModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-semibold mb-4 text-green-600">Set Job Done Details</h3>
        <form id="jobDoneForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Job Done">

            <div class="mb-3">
                <label class="block text-sm font-medium">Job Done Date</label>
                <input type="datetime-local" name="job_done_date"
                       value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full border rounded p-2 bg-gray-100" readonly>
            </div>

            <!-- <div class="mb-3">
                <label class="block text-sm font-medium">Testers (e.g., U Aye, Daw Mya)</label>
                <input type="text" name="testers" class="w-full border rounded p-2" required>
            </div> -->

            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeAllModals()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Save & Done</button>
            </div>
        </form>
    </div>
</div>

<!--Complete Modal -->
<div id="completedModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-semibold mb-4 text-amber-600">Complete Request Details</h3>
        <form id="completedForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Completed">

            <div class="mb-3">
                <label class="block text-sm font-medium">Job Close Date</label>
                <input type="datetime-local" name="job_close_date"
                       value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full border rounded p-2 bg-gray-100" readonly>
            </div>

            <!-- <div class="mb-3">
                <label class="block text-sm font-medium">User Feedback</label>
                <textarea name="user_feedback" class="w-full border rounded p-2" rows="3" required></textarea>
            </div> -->

            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeAllModals()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded">Finalize & Complete</button>
            </div>
        </form>
    </div>
</div>

{{-- ================================================================= --}}
{{-- 5. (EXISTING & NEW) SCRIPT --}}
{{-- ================================================================= --}}
<script>
// New general close function
function closeAllModals() {
    document.getElementById('inProgressModal').classList.add('hidden');
    document.getElementById('jobDoneModal').classList.add('hidden');
    document.getElementById('launchedModal').classList.add('hidden');
    document.getElementById('completedModal').classList.add('hidden');
    location.reload(); // Refresh after cancel, or remove if you handle state without refresh
}

function handleStatusChange(select, id) {
    const formAction = '/requests/' + id + '/softwareStatus';

    switch (select.value) {
        case 'In Progress':
            document.getElementById('inProgressModal').classList.remove('hidden');
            document.getElementById('inProgressForm').action = formAction;
            break;
        case 'Job Done':
            document.getElementById('jobDoneModal').classList.remove('hidden');
            document.getElementById('jobDoneForm').action = formAction;
            break;
        case 'Launched':
            document.getElementById('launchedModal').classList.remove('hidden');
            document.getElementById('launchedForm').action = formAction;
            break;
        case 'Completed':
            document.getElementById('completedModal').classList.remove('hidden');
            document.getElementById('completedForm').action = formAction;
            break;
        default:
            // For 'Open' or any other status without extra fields, submit directly
            select.form.submit();
            break;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    {{-- =============================================== --}}
    {{-- (NEW) SOFTWARE TAB FILTERING LOGIC --}}
    {{-- =============================================== --}}
    const softwareTabsContainer = document.getElementById('software-status-tabs');
    const softwareTableBody = document.getElementById('software-requests-table-body');
    const softwarePaginationContainer = document.querySelector('.pagination-container-software');

    if (softwareTabsContainer && softwareTableBody) {
        softwareTabsContainer.addEventListener('click', function(e) {
            e.preventDefault(); // Stop link from navigating
            const clickedTab = e.target.closest('.software-status-tab');
            if (!clickedTab) return; // Exit if clicked outside a tab

            const filterStatus = clickedTab.dataset.status;

            // 1. Update Tab visual state
            softwareTabsContainer.querySelectorAll('.software-status-tab').forEach(tab => {
                tab.classList.remove('border-indigo-500', 'text-indigo-600');
                tab.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
            });
            clickedTab.classList.add('border-indigo-500', 'text-indigo-600');
            clickedTab.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');

            // 2. Filter Table Rows
            const rows = softwareTableBody.getElementsByTagName('tr');
            let hasVisibleRows = false;
            for (const row of rows) {
                // Handle the 'empty' row case
                const emptyCell = row.querySelector('td[colspan="24"]'); // Use correct colspan
                if (emptyCell) {
                    // Always hide the "No requests found" row during filtering,
                    // show it only if no rows are visible after filtering 'All'.
                    row.style.display = 'none';
                    continue;
                }

                const statusSelect = row.querySelector('.software-status-select'); // Target correct select
                if (statusSelect) {
                    const rowStatus = statusSelect.value;

                    if (filterStatus === 'All' || rowStatus === filterStatus) {
                        row.style.display = ''; // Show row (default display)
                        hasVisibleRows = true;
                    } else {
                        row.style.display = 'none'; // Hide row
                    }
                } else {
                     // If a row somehow doesn't have a status select, hide it when filtering
                     if (filterStatus !== 'All') {
                         row.style.display = 'none';
                     } else {
                         row.style.display = ''; // Show non-standard rows only in 'All'
                         // Decide if these rows should count towards 'hasVisibleRows'
                     }
                }
            }

             // 3. Show "No requests found" row ONLY if 'All' has no rows OR a filter has no results
            const emptyRow = softwareTableBody.querySelector('td[colspan="24"]')?.closest('tr');
            if (emptyRow) {
                if (!hasVisibleRows) {
                    emptyRow.style.display = ''; // Show the 'empty' row
                } else {
                    emptyRow.style.display = 'none'; // Hide if other rows are visible
                }
                 // Special case: If filtering 'All' AND the original data was empty, show it.
                 // This requires knowing if $software_services was initially empty,
                 // which is tricky with client-side only. This basic logic works okay.
            }


            // 4. Show/Hide Pagination
             if (softwarePaginationContainer) {
                 if (filterStatus === 'All') {
                     softwarePaginationContainer.style.display = 'block';
                 } else {
                     softwarePaginationContainer.style.display = 'none'; // Keep hidden for filtered views
                 }
             }
        });

        // Trigger 'All' tab click initially if needed to hide empty row correctly on load
        // softwareTabsContainer.querySelector('[data-status="All"]').click();
    }

    // Existing modal close logic and status change handler should remain unchanged
    // Note: The handleStatusChange function is already defined outside DOMContentLoaded
});
</script>
