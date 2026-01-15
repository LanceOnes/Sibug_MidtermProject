    <x-layouts.app :title="__('Department Management')">
        <div class="management-section flex h-full w-full flex-1 flex-col gap-8 bg-gradient-to-br from-[#152032] to-[#507382] p-6 md:p-10 min-h-screen text-base md:text-lg">
        <!-- Toast Notifications -->
        <x-toast />

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Add New Department Form -->
            <div class="lg:col-span-1">
                <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-6 shadow-xl backdrop-blur-sm transition-all duration-300 hover:shadow-2xl">
                    <h2 class="mb-4 text-lg font-semibold text-white">Add New Department</h2>
                    <form action="{{ route('departments.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="mb-1 block text-sm font-medium text-zinc-300">Department Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="description" class="mb-1 block text-sm font-medium text-zinc-300">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">{{ old('description') }}</textarea>
                        </div>
                        <div>
                            <label for="positions" class="mb-1 block text-sm font-medium text-zinc-300">Positions</label>
                            <input type="text" name="positions" id="positions" value="{{ old('positions') }}"
                                placeholder="e.g., Manager, Coordinator, Specialist (comma-separated)"
                                class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">
                            <p class="mt-1 text-xs text-zinc-400">Enter positions separated by commas</p>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-[#152032]">
                            Add Department
                        </button>
                    </form>
                </div>
            </div>

            <!-- Departments Table -->
            <div class="lg:col-span-2">
                <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 shadow-xl backdrop-blur-sm transition-all duration-300 hover:shadow-2xl">
                    <div class="border-b border-zinc-700 px-6 py-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <h2 class="text-lg font-semibold text-white">Departments</h2>
                            <a href="{{ route('departments.export-pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-emerald-600 to-emerald-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-emerald-500 hover:to-emerald-600 hover:scale-105 hover:shadow-xl">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Export PDF
                            </a>
                        </div>
                    </div>
                    <!-- Search Section -->
                    <div class="border-b border-[#507382]/30 px-6 py-4 bg-[#152032]/40">
                        <form method="GET" action="{{ route('departments.index') }}" class="flex flex-col sm:flex-row gap-3">
                            <div class="flex-1">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or description..." 
                                    class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105">
                                    Search
                                </button>
                                @if(request()->has('search'))
                                    <a href="{{ route('departments.index') }}" class="rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-300 hover:bg-[#152032]/80 hover:text-white">
                                        Clear
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-[#152032]/80 backdrop-blur-sm">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Positions</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Employees</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-700/50 bg-transparent">
                                @forelse($departments as $department)
                                    <tr class="transition-all duration-300 hover:bg-[#152032]/50 hover:scale-[1.01] hover:shadow-lg cursor-pointer">
                                        <td class="px-6 py-4 text-sm font-medium text-white transition-all duration-300">
                                            {{ $department->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-zinc-400 transition-all duration-300">
                                            {{ $department->description ? \Illuminate\Support\Str::limit($department->description, 50) : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-zinc-400">
                                            <span class="inline-flex items-center rounded-full bg-violet-500/20 px-2.5 py-0.5 text-xs font-medium text-violet-300 backdrop-blur-sm transition-all duration-300 hover:scale-110">
                                                {{ $department->positions_count }} {{ $department->positions_count == 1 ? 'position' : 'positions' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-zinc-400">
                                            <span class="inline-flex items-center rounded-full bg-blue-500/20 px-2.5 py-0.5 text-xs font-medium text-blue-300 backdrop-blur-sm transition-all duration-300 hover:scale-110">
                                                {{ $department->employees_count }} {{ $department->employees_count == 1 ? 'employee' : 'employees' }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                            <button type="button" onclick="openEditModal(@js(route('departments.update', $department)), @js($department->name), @js($department->description), @js($department->positions->pluck('name')->implode(', ')))" 
                                                class="mr-2 px-4 py-2 rounded-lg text-blue-200 transition-all duration-300 hover:text-white hover:bg-blue-500/30 hover:scale-110">
                                                Edit
                                            </button>
                                            <button type="button" onclick="openDeleteModal(@js(route('departments.destroy', $department)), @js($department->name), 'department')" 
                                                class="px-4 py-2 rounded-lg text-red-200 transition-all duration-300 hover:text-white hover:bg-red-500/30 hover:scale-110">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-zinc-400">
                                            No departments found.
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

    <!-- Delete Confirmation Modal -->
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

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032] to-[#507382] p-6 shadow-2xl backdrop-blur-sm">
            <h2 class="mb-4 text-lg font-semibold text-white">Edit Department</h2>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_name" class="mb-1 block text-sm font-medium text-zinc-300">Department Name</label>
                    <input type="text" name="name" id="edit_name" required
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                    <div>
                        <label for="edit_description" class="mb-1 block text-sm font-medium text-zinc-300">Description</label>
                        <textarea name="description" id="edit_description" rows="4"
                            class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300"></textarea>
                    </div>
                    <div>
                        <label for="edit_positions" class="mb-1 block text-sm font-medium text-zinc-300">Positions</label>
                        <input type="text" name="positions" id="edit_positions"
                            placeholder="e.g., Manager, Coordinator, Specialist (comma-separated)"
                            class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-3 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-300">
                        <p class="mt-1 text-xs text-zinc-400">Enter new positions separated by commas (existing positions will be preserved)</p>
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
        
        function openEditModal(actionUrl, name, description, positions) {
            document.getElementById('editForm').action = actionUrl;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description || '';
            document.getElementById('edit_positions').value = positions || '';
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

        function openDeleteModal(actionUrl, name, type) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const message = document.getElementById('deleteMessage');
            form.action = actionUrl;
            if (type === 'employee') {
                message.textContent = `Are you sure you want to move employee "${name}" to trash? This action can be undone from the Trash page.`;
            } else {
                message.textContent = `Are you sure you want to move department "${name}" to trash? This will set all related employees' department to null.`;
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close delete modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>

        <style>
            .management-section label,
            .management-section select,
            .management-section input,
            .management-section textarea {
                font-size: 1.05rem;
            }

            .management-section input,
            .management-section select,
            .management-section textarea {
                padding: 0.85rem 1rem;
                border-radius: 0.9rem;
            }

            .management-section button {
                font-size: 1.05rem;
                padding: 0.85rem 1rem;
            }

            .management-section table thead th {
                font-size: 0.95rem;
                letter-spacing: 0.08em;
                padding: 1rem 1.25rem;
            }

            .management-section table tbody td {
                font-size: 1.05rem;
                padding: 1.1rem 1.25rem;
            }
        </style>
</x-layouts.app>

