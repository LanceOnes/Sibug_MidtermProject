<div id="toast-container" class="fixed top-4 right-4 z-[9999] space-y-2 pointer-events-none">
    <!-- Toast messages will be inserted here -->
</div>

<script>
    // Toast notification system
    function showToast(message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed top-4 right-4 z-[9999] space-y-2 pointer-events-none';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        const toastId = 'toast-' + Date.now();
        toast.id = toastId;
        
        const isSuccess = type === 'success';
        const bgColor = isSuccess 
            ? 'bg-gradient-to-r from-emerald-900/95 to-emerald-800/95 border-emerald-700' 
            : 'bg-gradient-to-r from-red-900/95 to-red-800/95 border-red-700';
        const iconColor = isSuccess ? 'text-emerald-400' : 'text-red-400';
        const textColor = isSuccess ? 'text-emerald-200' : 'text-red-200';
        
        const successIcon = `
            <svg class="h-5 w-5 ${iconColor}" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
        `;
        
        const errorIcon = `
            <svg class="h-5 w-5 ${iconColor}" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
        `;

        toast.className = `${bgColor} border rounded-xl shadow-2xl backdrop-blur-sm p-4 min-w-[300px] max-w-md transform transition-all duration-300 ease-in-out translate-x-full opacity-0 pointer-events-auto`;
        toast.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    ${isSuccess ? successIcon : errorIcon}
                </div>
                <div class="flex-1">
                    <p class="${textColor} text-sm font-medium">${escapeHtml(message)}</p>
                </div>
                <button onclick="closeToast('${toastId}')" class="flex-shrink-0 ${textColor} hover:opacity-75 transition-opacity" type="button">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        `;

        container.appendChild(toast);

        // Trigger animation
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');
        }, 10);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            closeToast(toastId);
        }, 5000);
    }

    function closeToast(toastId) {
        const toast = document.getElementById(toastId);
        if (!toast) return;

        toast.classList.remove('translate-x-0', 'opacity-100');
        toast.classList.add('translate-x-full', 'opacity-0');

        setTimeout(() => {
            toast.remove();
        }, 300);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Show toast on page load if there's a session message
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @endif

        @if($errors->any())
            @foreach($errors->all() as $error)
                showToast(@json($error), 'error');
            @endforeach
        @endif
    });
</script>

