<?php
// app/views/layouts/footer.php
if (!defined('APP_INIT')) die('Direct access not permitted');
?>
    <!-- Global Modal Overlay Container (for Dynamic Modals) -->
    <div id="global-modal-overlay" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 hidden flex items-center justify-center p-4">
        <div id="global-modal-content" class="bg-slate-900/95 border border-white/15 text-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden transform transition-all scale-95 opacity-0">
            <!-- Modal Body will be dynamically injected or toggled -->
        </div>
    </div>

    <!-- Lucide Icons Initializer -->
    <script>
        lucide.createIcons();

        // Helper Modal Functions
        function openModal(modalId) {
            const m = document.getElementById(modalId);
            if (m) {
                m.classList.remove('hidden');
                m.classList.add('flex');
            }
        }

        function closeModal(modalId) {
            const m = document.getElementById(modalId);
            if (m) {
                m.classList.add('hidden');
                m.classList.remove('flex');
            }
        }
    </script>
</body>
</html>
