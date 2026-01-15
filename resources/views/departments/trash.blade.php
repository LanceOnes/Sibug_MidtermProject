<x-layouts.app :title="__('Trash - Departments')">
    <div class="trash-section flex h-full w-full flex-1 flex-col gap-8 bg-gradient-to-br from-[#152032] to-[#507382] p-6 md:p-10 min-h-screen">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-white">Trash - Departments</h1>
            <a href="{{ route('departments.index') }}" class="rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105">
                Back to Departments
            </a>
        </div>

        <!-- Toast Notifications -->
        <x-toast />

        <!-- Search Section -->
        <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 p-6 shadow-xl backdrop-blur-sm">
            <form method="GET" action="{{ route('departments.trash') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or description..." 
                        class="w-full rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm text-white placeholder-zinc-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 hover:from-blue-500 hover:to-blue-600 hover:scale-105">
                        Search
                    </button>
                    @if(request()->has('search'))
                        <a href="{{ route('departments.trash') }}" class="rounded-lg border border-[#507382]/40 bg-[#152032]/60 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-300 hover:bg-[#152032]/80 hover:text-white">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Trashed Departments Table -->
        <div class="rounded-xl border border-[#507382]/30 bg-gradient-to-br from-[#152032]/95 to-[#507382]/95 shadow-xl backdrop-blur-sm">
            <div class="border-b border-[#507382]/30 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Deleted Departments</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#152032]/80 backdrop-blur-sm">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Deleted At</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-700/50 bg-transparent">
                        @forelse($departments as $department)
                            <tr class="transition-all duration-300 hover:bg-[#152032]/50">
                                <td class="px-6 py-4 text-sm font-medium text-white">
                                    {{ $department->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-zinc-400">
                                    {{ $department->description ? \Illuminate\Support\Str::limit($department->description, 50) : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-zinc-400">
                                    {{ $department->deleted_at->format('M d, Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                    <form action="{{ route('departments.restore', $department->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="mr-2 px-3 py-1.5 rounded-lg text-emerald-400 transition-all duration-300 hover:text-emerald-300 hover:bg-emerald-500/20 hover:scale-110">
                                            Restore
                                        </button>
                                    </form>
                                    <button type="button"
                                        onclick="openForceDeleteModal(@js(route('departments.force-delete', $department->id)), @js($department->name))" 
                                        class="px-3 py-1.5 rounded-lg text-red-400 transition-all duration-300 hover:text-red-300 hover:bg-red-500/20 hover:scale-110">
                                        Delete Permanently
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-zinc-400">
                                    No deleted departments found.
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
            <p class="mb-6 text-sm text-zinc-300" id="forceDeleteMessage">Are you sure you want to permanently delete this department? This action cannot be undone.</p>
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
            message.textContent = `Are you sure you want to permanently delete department "${name}"? This action cannot be undone.`;
            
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
