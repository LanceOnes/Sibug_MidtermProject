    <x-layouts.app :title="__('Dashboard')">
        <div class="dashboard-section flex h-full w-full flex-1 flex-col gap-8 bg-gradient-to-br from-[#152032] to-[#507382] p-6 md:p-10 min-h-screen text-base md:text-lg">

        <!-- Statistics Cards -->
        <div class="grid gap-6 md:grid-cols-3">
            <div class="stats-card rounded-2xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-8 shadow-xl backdrop-blur-sm transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-blue-400/50 cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-zinc-400">Total Employees</p>
                        <p class="mt-2 text-3xl font-bold text-white transition-all duration-300 hover:scale-110 inline-block">{{ $totalEmployees }}</p>
                    </div>
                    <div class="rounded-lg bg-blue-500/20 p-3 backdrop-blur-sm transition-all duration-300 hover:scale-110 hover:bg-blue-500/30">
                        <svg class="h-6 w-6 text-blue-400 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stats-card rounded-2xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-8 shadow-xl backdrop-blur-sm transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-emerald-400/50 cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-zinc-400">Total Departments</p>
                        <p class="mt-2 text-3xl font-bold text-white transition-all duration-300 hover:scale-110 inline-block">{{ $totalDepartments }}</p>
                    </div>
                    <div class="rounded-lg bg-emerald-500/20 p-3 backdrop-blur-sm transition-all duration-300 hover:scale-110 hover:bg-emerald-500/30">
                        <svg class="h-6 w-6 text-emerald-400 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stats-card rounded-2xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-8 shadow-xl backdrop-blur-sm transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-violet-400/50 cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-zinc-400">System Status</p>
                        <p class="mt-2 text-3xl font-bold text-emerald-400 transition-all duration-300 hover:scale-110 inline-block">Active</p>
                    </div>
                    <div class="rounded-lg bg-violet-500/20 p-3 backdrop-blur-sm transition-all duration-300 hover:scale-110 hover:bg-violet-500/30">
                        <svg class="h-6 w-6 text-violet-400 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Toast Notifications -->
        <x-toast />

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Add New Employee Form -->
            <div class="lg:col-span-1">
                <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-6 shadow-xl backdrop-blur-sm transition-all duration-300 hover:shadow-2xl">
                    <h2 class="mb-4 text-lg font-semibold text-white">Add New Employee</h2>
                    <form action="{{ route('employees.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="first_name" class="mb-1 block text-xs font-medium text-zinc-300">First Name</label>
                                <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required
                                    class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>
                            <div>
                                <label for="last_name" class="mb-1 block text-xs font-medium text-zinc-300">Last Name</label>
                                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required
                                    class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>
                        </div>
                        <div>
                            <label for="email" class="mb-1 block text-xs font-medium text-zinc-300">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="phone" class="mb-1 block text-xs font-medium text-zinc-300">Phone</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>
                            <div>
                                <label for="hire_date" class="mb-1 block text-xs font-medium text-zinc-300">Hire Date</label>
                                <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date') }}" required
                                    class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>
                        </div>
                        <div>
                            <label for="department_id" class="mb-1 block text-xs font-medium text-zinc-300">Department</label>
                            <select name="department_id" id="department_id"
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="position_id" class="mb-1 block text-xs font-medium text-zinc-300">Position</label>
                            <select name="position_id" id="position_id" required
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">
                                <option value="">Select Department First</option>
                            </select>
                        </div>
                        <div>
                            <label for="salary" class="mb-1 block text-xs font-medium text-zinc-300">Salary</label>
                            <input type="number" step="0.01" name="salary" id="salary" value="{{ old('salary') }}"
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <button type="submit" class="mt-2 w-full rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-[#152032]">
                            Add Employee
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 shadow-xl backdrop-blur-sm transition-all duration-300 hover:shadow-2xl">
                    <div class="border-b border-[#507382]/30 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Employees</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                    <thead class="bg-[#152032]/80 backdrop-blur-sm">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Position</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Department</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-700/50 bg-transparent">
                        @forelse($employees as $employee)
                            <tr class="transition-all duration-300 hover:bg-[#152032]/50 hover:scale-[1.01] hover:shadow-lg cursor-pointer">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-white transition-all duration-300">
                                    {{ $employee->full_name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-400 transition-all duration-300">
                                    {{ $employee->email }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-400 transition-all duration-300">
                                    @if($employee->position_id && $employee->positionRelation)
                                        {{ $employee->positionRelation->name }}
                                    @else
                                        {{ $employee->getAttributes()['position'] ?? 'N/A' }}
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-400 transition-all duration-300">
                                    {{ $employee->department ? $employee->department->name : 'N/A' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @php
                                        $yearsOfService = now()->diffInYears($employee->hire_date);
                                        $status = $yearsOfService >= 5 ? 'Senior' : ($yearsOfService >= 2 ? 'Active' : 'New');
                                        if ($status === 'Senior') {
                                            $statusClass = 'bg-emerald-500/20 text-emerald-300';
                                        } elseif ($status === 'Active') {
                                            $statusClass = 'bg-blue-500/20 text-blue-300';
                                        } else {
                                            $statusClass = 'bg-yellow-500/20 text-yellow-300';
                                        }
                                    @endphp
                                    <span class="inline-flex items-center rounded-full {{ $statusClass }} px-2.5 py-0.5 text-xs font-medium backdrop-blur-sm transition-all duration-300 hover:scale-110">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                    <button onclick="openEditModal({{ $employee->id }}, '{{ $employee->first_name }}', '{{ $employee->last_name }}', '{{ $employee->email }}', '{{ $employee->phone }}', '{{ $employee->hire_date->format('Y-m-d') }}', '{{ $employee->position }}', {{ $employee->position_id ?? 'null' }}, '{{ $employee->salary }}', {{ $employee->department_id ?? 'null' }})" 
                                        class="mr-2 px-3 py-1.5 rounded-lg text-blue-400 transition-all duration-300 hover:text-blue-300 hover:bg-blue-500/20 hover:scale-110">
                                        Edit
                                    </button>
                                    <button onclick="openDeleteModal({{ $employee->id }}, '{{ addslashes($employee->full_name) }}', 'employee')" 
                                        class="px-3 py-1.5 rounded-lg text-red-400 transition-all duration-300 hover:text-red-300 hover:bg-red-500/20 hover:scale-110">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-zinc-400">
                                    No employees found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032] to-[#507382] p-6 shadow-2xl backdrop-blur-sm">
            <h2 class="mb-4 text-lg font-semibold text-white">Confirm Delete</h2>
            <p class="mb-6 text-sm text-zinc-300" id="deleteMessage">Are you sure you want to delete this item?</p>
            <form id="deleteForm" method="POST" class="flex gap-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex-1 rounded-lg bg-gradient-to-r from-red-600 to-red-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-red-500 hover:to-red-600 hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-[#152032]">
                    Delete
                </button>
                <button type="button" onclick="closeDeleteModal()" class="flex-1 rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-300 hover:bg-[#152032]/80 hover:text-white hover:scale-105 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#507382] focus:ring-offset-2 focus:ring-offset-[#152032]">
                    Cancel
                </button>
            </form>
        </div>
    </div>

   
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032] to-[#507382] p-6 shadow-2xl backdrop-blur-sm">
            <h2 class="mb-4 text-lg font-semibold text-white">Edit Employee</h2>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_first_name" class="mb-1 block text-sm font-medium text-zinc-300">First Name</label>
                    <input type="text" name="first_name" id="edit_first_name" required
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label for="edit_last_name" class="mb-1 block text-sm font-medium text-zinc-300">Last Name</label>
                    <input type="text" name="last_name" id="edit_last_name" required
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label for="edit_email" class="mb-1 block text-sm font-medium text-zinc-300">Email</label>
                    <input type="email" name="email" id="edit_email" required
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label for="edit_phone" class="mb-1 block text-sm font-medium text-zinc-300">Phone</label>
                    <input type="text" name="phone" id="edit_phone"
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label for="edit_hire_date" class="mb-1 block text-sm font-medium text-zinc-300">Hire Date</label>
                    <input type="date" name="hire_date" id="edit_hire_date" required
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label for="edit_department_id" class="mb-1 block text-sm font-medium text-zinc-300">Department</label>
                    <select name="department_id" id="edit_department_id"
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">
                        <option value="">Select Department (Optional)</option>
                        @php
                            $departments = \App\Models\Department::orderBy('name')->get();
                        @endphp
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit_position_id" class="mb-1 block text-sm font-medium text-zinc-300">Position</label>
                    <select name="position_id" id="edit_position_id" required
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">
                        <option value="">Select Department First</option>
                    </select>
                </div>
                <div>
                    <label for="edit_salary" class="mb-1 block text-sm font-medium text-zinc-300">Salary</label>
                    <input type="number" step="0.01" name="salary" id="edit_salary"
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-[#152032]">
                        Update
                    </button>
                    <button type="button" onclick="closeEditModal()" class="flex-1 rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-300 hover:bg-[#152032]/80 hover:text-white hover:scale-105 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#507382] focus:ring-offset-2 focus:ring-offset-[#152032]">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const baseUrl = '{{ url('/') }}';
        
       
        async function loadPositions(departmentId, positionSelectId, selectedPositionId = null) {
            const positionSelect = document.getElementById(positionSelectId);
            
            if (!departmentId) {
                positionSelect.innerHTML = '<option value="">Select Department First</option>';
                return;
            }
            
            try {
                const response = await fetch(`${baseUrl}/employees/positions/${departmentId}`);
                const positions = await response.json();
                
                positionSelect.innerHTML = '<option value="">Select Position</option>';
                
                positions.forEach(position => {
                    const option = document.createElement('option');
                    option.value = position.id;
                    option.textContent = position.name;
                    if (selectedPositionId && position.id == selectedPositionId) {
                        option.selected = true;
                    }
                    positionSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Error loading positions:', error);
                positionSelect.innerHTML = '<option value="">Error loading positions</option>';
            }
        }
        
        // Handle department change for add form
        document.getElementById('department_id')?.addEventListener('change', function() {
            loadPositions(this.value, 'position_id');
        });
        
        // Handle department change for edit form
        document.getElementById('edit_department_id')?.addEventListener('change', function() {
            loadPositions(this.value, 'edit_position_id');
        });
        
        function openEditModal(id, firstName, lastName, email, phone, hireDate, position, positionId, salary, departmentId) {
            document.getElementById('editForm').action = `${baseUrl}/employees/${id}`;
            document.getElementById('edit_first_name').value = firstName;
            document.getElementById('edit_last_name').value = lastName;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_phone').value = phone || '';
            document.getElementById('edit_hire_date').value = hireDate;
            document.getElementById('edit_salary').value = salary || '';
            document.getElementById('edit_department_id').value = departmentId || '';
            
            // Load positions for the selected department
            if (departmentId) {
                loadPositions(departmentId, 'edit_position_id', positionId);
            } else {
                document.getElementById('edit_position_id').innerHTML = '<option value="">Select Department First</option>';
            }
            
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }

        
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        
        function openDeleteModal(id, name, type) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const message = document.getElementById('deleteMessage');
            
            if (type === 'employee') {
                form.action = `${baseUrl}/employees/${id}`;
                message.textContent = `Are you sure you want to delete employee "${name}"? This action cannot be undone.`;
            } else {
                form.action = `${baseUrl}/departments/${id}`;
                message.textContent = `Are you sure you want to delete department "${name}"? This will set all related employees' department to null.`;
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

       
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>

        <style>
            .dashboard-section label,
            .dashboard-section select,
            .dashboard-section input,
            .dashboard-section textarea {
                font-size: 1.05rem;
            }

            .dashboard-section input,
            .dashboard-section select,
            .dashboard-section textarea {
                padding: 0.85rem 1rem;
                border-radius: 0.9rem;
            }

            .dashboard-section button {
                font-size: 1.05rem;
                padding: 0.85rem 1rem;
            }

            .dashboard-section table thead th {
                font-size: 0.95rem;
                letter-spacing: 0.08em;
                padding: 1rem 1.25rem;
            }

            .dashboard-section table tbody td {
                font-size: 1.05rem;
                padding: 1.1rem 1.25rem;
            }

            .dashboard-section .stats-card p:first-child {
                font-size: 1rem;
                letter-spacing: 0.08em;
            }

            .dashboard-section .stats-card p:last-child {
                font-size: 2.5rem;
            }
        </style>
</x-layouts.app>
