<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title','Titik Baliho')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
</head>
<body class="bg-gray-50 font-sans text-gray-900">
    <div class="min-h-screen">
        @yield('content')
    </div>
    <script>
      tailwind.config = {
        theme: { extend: { fontFamily: { sans: ['Inter','sans-serif'] } } }
      }
      window.addEventListener('load', () => lucide.createIcons());
    </script>
    
    <!-- APP MODAL (Global) -->
    <div id="app-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" onclick="closeAppModal()"></div>
    
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Modal Panel -->
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div id="modal-icon-container" class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <!-- Icon injected by JS -->
                                <i id="modal-icon" data-lucide="alert-triangle" class="h-6 w-6 text-red-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Konfirmasi</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500" id="modal-message">Apakah Anda yakin?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button" id="btn-modal-confirm" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                            Ya, Lanjutkan
                        </button>
                        <button type="button" onclick="closeAppModal()" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let pendingAction = null; // Store function to run on confirm

        function showAppModal(message, type = 'info', title = null, confirmCallback = null) {
            const modal = document.getElementById('app-modal');
            const titleEl = document.getElementById('modal-title');
            const msgEl = document.getElementById('modal-message');
            const iconContainer = document.getElementById('modal-icon-container');
            const iconEl = document.getElementById('modal-icon');
            const btnConfirm = document.getElementById('btn-modal-confirm');

            // Set Content
            msgEl.textContent = message;
            
            // Configure based on Type
            if (type === 'error') {
                titleEl.textContent = title || 'Terjadi Kesalahan';
                iconContainer.className = "mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10";
                iconEl.className = "h-6 w-6 text-red-600";
                iconEl.setAttribute('data-lucide', 'alert-circle');
                btnConfirm.className = "hidden"; // Hide confirm button for simple alerts, OR generic OK
                if(!confirmCallback) { 
                     // Make it an "OK" button just to close
                     btnConfirm.className = "inline-flex w-full justify-center rounded-md bg-pink-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-500 sm:ml-3 sm:w-auto";
                     btnConfirm.textContent = "OK";
                     btnConfirm.onclick = closeAppModal;
                     btnConfirm.classList.remove('hidden'); // Ensure visible
                }
            } else if (type === 'success') {
                titleEl.textContent = title || 'Berhasil';
                iconContainer.className = "mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10";
                iconEl.className = "h-6 w-6 text-green-600";
                iconEl.setAttribute('data-lucide', 'check-circle');
                 // Make it an "OK" button
                 btnConfirm.className = "inline-flex w-full justify-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 sm:ml-3 sm:w-auto";
                 btnConfirm.textContent = "OK";
                 btnConfirm.onclick = closeAppModal;
            } else if (type === 'confirm') {
                titleEl.textContent = title || 'Konfirmasi';
                iconContainer.className = "mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10";
                iconEl.className = "h-6 w-6 text-yellow-600";
                iconEl.setAttribute('data-lucide', 'alert-triangle');
                btnConfirm.className = "inline-flex w-full justify-center rounded-md bg-pink-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-500 sm:ml-3 sm:w-auto";
                btnConfirm.textContent = "Ya, Lanjutkan";
            }

            // Handle Confirm Callback
            if (confirmCallback) {
                btnConfirm.classList.remove('hidden');
                btnConfirm.onclick = () => {
                    confirmCallback();
                    closeAppModal();
                };
            }

            // Show
            modal.classList.remove('hidden');
            if(window.lucide) window.lucide.createIcons();
        }

        function closeAppModal() {
            document.getElementById('app-modal').classList.add('hidden');
        }

        // Helper for Forms & Links
        function confirmAppAction(event, element, message = 'Anda yakin ingin melanjutkan?') {
            event.preventDefault(); // Stop default action immediately

            showAppModal(message, 'confirm', 'Konfirmasi Tindakan', () => {
                // Determine action type
                if (element.tagName === 'FORM') {
                    element.submit();
                } else if (element.tagName === 'A') {
                    window.location.href = element.href;
                } else if (element.tagName === 'BUTTON' && element.type === 'submit') {
                     // Find parent form
                     const form = element.closest('form');
                     if(form) form.submit();
                }
            });
            return false; // Prevent default form submit
        }
    </script>

    @stack('scripts')
</body>
</html>
