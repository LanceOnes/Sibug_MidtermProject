<x-layouts.app :title="__('Trash - Employees')">
    <div class="trash-section flex h-full w-full flex-1 flex-col gap-8 bg-gradient-to-br from-[#152032] to-[#507382] p-6 md:p-10 min-h-screen">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-white">Trash - Employees</h1>
            <a href="{{ route('dashboard') }}" class="rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105">
                Back to Dashboard
            </a>
        </div>

        <!-- Toast Notifications -->
        <x-toast />

        <!-- Search and Filter Section -->
        <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-6 shadow-xl backdrop-blur-sm">
            <form method="GET" action="{{ route('employees.trash') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or position..." 
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div class="sm:w-48">
                    <select name="department_id" class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm text-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105">
                        Search
                    </button>
                    @if(request()->hasAny(['search', 'department_id']))
                        <a href="{{ route('employees.trash') }}" class="rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-300 hover:bg-[#152032]/80 hover:text-white">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Trashed Employees Table -->
        <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 shadow-xl backdrop-blur-sm">
            <div class="border-b border-[#507382]/30 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Deleted Employees</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#152032]/80 backdrop-blur-sm">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Photo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Deleted At</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-700/50 bg-transparent">
                        @forelse($employees as $employee)
                            <tr class="transition-all duration-300 hover:bg-[#152032]/50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @if($employee->photo)
                                        <img src="{{ Storage::url($employee->photo) }}" alt="{{ $employee->full_name }}" 
                                            class="h-10 w-10 rounded-full object-cover ring-2 ring-[#507382]/50">
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-700 text-xs font-semibold text-white ring-2 ring-[#507382]/50">
                                            {{ $employee->initials }}
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-white">
                                    {{ $employee->full_name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-400">
                                    {{ $employee->email }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-400">
                                    {{ $employee->deleted_at->format('M d, Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                    <form action="{{ route('employees.restore', $employee->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="mr-2 px-3 py-1.5 rounded-lg text-emerald-400 transition-all duration-300 hover:text-emerald-300 hover:bg-emerald-500/20 hover:scale-110">
                                            Restore
                                        </button>
                                    </form>
                                    <button type="button"
                                        onclick="openForceDeleteModal(@js(route('employees.force-delete', $employee->id)), @js($employee->full_name))" 
                                        class="px-3 py-1.5 rounded-lg text-red-400 transition-all duration-300 hover:text-red-300 hover:bg-red-500/20 hover:scale-110">
                                        Delete Permanently
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-zinc-400">
                                    No deleted employees found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Force Delete Confirmation Modal -->
    <div id="forceDeleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032] to-[#507382] p-6 shadow-2xl backdrop-blur-sm">
            <h2 class="mb-4 text-lg font-semibold text-white">Permanently Delete</h2>
            <p class="mb-6 text-sm text-zinc-300" id="forceDeleteMessage">Are you sure you want to permanently delete this employee? This action cannot be undone.</p>
            <form id="forceDeleteForm" method="POST" class="flex gap-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex-1 rounded-lg bg-gradient-to-r from-red-600 to-red-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-red-500 hover:to-red-600 hover:scale-105 hover:shadow-xl">
                    Delete Permanently
                </button>
                <button type="button" onclick="closeForceDeleteModal()" class="flex-1 rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-300 hover:bg-[#152032]/80 hover:text-white hover:scale-105">
                    Cancel
                </button>
            </form>
        </div>
    </div>

    <script>
        function openForceDeleteModal(actionUrl, name) {
            const modal = document.getElementById('forceDeleteModal');
            const form = document.getElementById('forceDeleteForm');
            const message = document.getElementById('forceDeleteMessage');
            
            form.action = actionUrl;
            message.textContent = `Are you sure you want to permanently delete employee "${name}"? This action cannot be undone.`;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeForceDeleteModal() {
            const modal = document.getElementById('forceDeleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('forceDeleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeForceDeleteModal();
            }
        });
    </script>
</x-layouts.app>
