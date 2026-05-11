(function () {
    const pageData = document.getElementById('ownerDashboardData');
    if (!pageData) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const modal = document.getElementById('bookingConfirmModal');
    const confirmText = document.getElementById('bookingConfirmText');
    const confirmActionBtn = document.getElementById('bookingConfirmActionBtn');
    const activeBookingsCount = document.getElementById('activeBookingsCount');
    const pendingBookingsCount = document.getElementById('pendingBookingsCount');
    const toastContainer = document.getElementById('toastContainer');
    const endpointTemplate = pageData.dataset.statusEndpointTemplate;
    let pendingAction = null;

    const statusStyles = {
        pending: 'bg-orange-100 text-orange-800',
        confirmed: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800',
    };

    const showToast = (message, type = 'success') => {
        const toast = document.createElement('div');
        toast.className = `px-4 py-3 rounded shadow text-white ${type === 'success' ? 'bg-green-600' : 'bg-red-600'}`;
        toast.textContent = message;
        toastContainer.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    };

    const toggleModal = (show) => {
        modal.classList.toggle('hidden', !show);
        modal.classList.toggle('flex', show);
    };

    const setButtonLoading = (button, isLoading, loadingText = 'Processing...') => {
        if (!button.dataset.defaultLabel) {
            button.dataset.defaultLabel = button.innerHTML;
        }
        button.disabled = isLoading;
        button.innerHTML = isLoading ? `<i class="fas fa-spinner fa-spin mr-2"></i>${loadingText}` : button.dataset.defaultLabel;
    };

    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', () => toggleModal(false));
    });

    document.querySelectorAll('.booking-status-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const bookingId = button.dataset.bookingId;
            const status = button.dataset.status;
            pendingAction = { bookingId, status };
            confirmText.textContent = `Are you sure you want to ${status === 'confirmed' ? 'confirm' : 'reject'} this booking?`;
            toggleModal(true);
        });
    });

    confirmActionBtn?.addEventListener('click', async () => {
        if (!pendingAction) {
            return;
        }

        const { bookingId, status } = pendingAction;
        const row = document.getElementById(`booking-row-${bookingId}`);
        const actionButtons = row ? row.querySelectorAll('.booking-status-btn') : [];

        setButtonLoading(confirmActionBtn, true, 'Saving...');
        actionButtons.forEach((btn) => setButtonLoading(btn, true, 'Please wait...'));

        try {
            const endpoint = endpointTemplate.replace('__BOOKING_ID__', bookingId);
            const response = await fetch(endpoint, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status }),
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Failed to update booking status.');
            }

            const statusTag = document.getElementById(`booking-status-${bookingId}`);
            if (statusTag) {
                statusTag.className = `px-2 py-1 rounded text-sm ${statusStyles[data.booking.status]}`;
                statusTag.textContent = data.booking.status.charAt(0).toUpperCase() + data.booking.status.slice(1);
            }

            if (row) {
                const actionCell = row.querySelector('td:last-child');
                if (actionCell) {
                    actionCell.innerHTML = '<span class="text-sm text-gray-500">No actions</span>';
                }
            }

            if (activeBookingsCount) {
                activeBookingsCount.textContent = data.stats.activeBookings;
            }
            if (pendingBookingsCount) {
                pendingBookingsCount.textContent = data.stats.pendingBookings;
            }

            showToast(data.message, 'success');
            toggleModal(false);
        } catch (error) {
            showToast(error.message || 'Something went wrong.', 'error');
        } finally {
            setButtonLoading(confirmActionBtn, false);
            actionButtons.forEach((btn) => setButtonLoading(btn, false));
            pendingAction = null;
        }
    });
})();
