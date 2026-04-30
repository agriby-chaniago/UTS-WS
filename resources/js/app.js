// ============================================================================
// Modal System
// ============================================================================

function initializeModals() {
    function openModal(modalEl) {
        modalEl.classList.remove("hidden");
        modalEl.classList.add("flex");
        modalEl.setAttribute("aria-hidden", "false");

        // Trap focus within modal
        const closeBtn = modalEl.querySelector("[data-modal-close]");
        if (closeBtn) closeBtn.focus();
    }

    function closeModal(modalEl) {
        modalEl.classList.add("hidden");
        modalEl.classList.remove("flex");
        modalEl.setAttribute("aria-hidden", "true");
    }

    // Open modal when clicking trigger
    document.addEventListener("click", (e) => {
        const openBtn = e.target.closest("[data-modal-open]");
        if (openBtn) {
            const modalId = openBtn.getAttribute("data-modal-open");
            const modal = document.getElementById(modalId);
            if (modal) openModal(modal);
        }

        // Close modal when clicking close button
        const closeBtn = e.target.closest("[data-modal-close]");
        if (closeBtn) {
            const modal = closeBtn.closest("[data-modal-root]");
            if (modal) closeModal(modal);
        }

        // Close modal when clicking backdrop
        const backdrop = e.target.closest("[data-modal-backdrop]");
        if (backdrop) {
            const modal = backdrop.closest("[data-modal-root]");
            if (modal) closeModal(modal);
        }
    });

    // Close modal on Escape key
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            document.querySelectorAll("[data-modal-root]").forEach((modal) => {
                if (!modal.classList.contains("hidden")) closeModal(modal);
            });
        }
    });
}

// Initialize modals when DOM is ready
document.addEventListener("DOMContentLoaded", initializeModals);

// Re-initialize modals after Livewire updates
document.addEventListener("livewire:updated", initializeModals);
