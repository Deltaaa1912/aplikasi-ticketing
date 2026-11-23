/**
 * Master Data Alpine.js State Component
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('masterData', (initialTab = 'departments') => ({
        activeTab: initialTab,
        modalType: null,
        editItem: null,
        deleteFormAction: null,
        deleteItemName: '',
        staffFilter: 'all',
        staffSearch: '',
        regularSearch: '',
        deptSearch: '',
        appSearch: '',
        featureSearch: '',
        catSearch: '',
        slaSearch: '',
        picSearch: '',
        showToast: false,
        toastMessage: '',

        matchesSearch(query, ...fields) {
            const q = (query || '').trim().toLowerCase();
            if (!q) return true;
            return fields.some(f => String(f || '').toLowerCase().includes(q));
        },

        openAddModal(type) {
            this.modalType = type;
            this.editItem = null;
        },

        openEditModal(type, item) {
            this.modalType = type;
            this.editItem = item;
        },

        confirmDelete(actionUrl, itemName) {
            this.deleteFormAction = actionUrl;
            this.deleteItemName = itemName;
        },

        closeModal() {
            this.modalType = null;
            this.editItem = null;
        },

        closeDelete() {
            this.deleteFormAction = null;
            this.deleteItemName = '';
        },

        async resetPassword(url, userName) {
            if (!confirm(`Reset password ${userName} ke default (12345678)?`)) {
                return;
            }

            try {
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : '',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    this.toastMessage = data.message;
                    this.showToast = true;
                    setTimeout(() => { this.showToast = false; }, 4000);
                } else {
                    this.toastMessage = data.message || 'Gagal mereset password.';
                    this.showToast = true;
                    setTimeout(() => { this.showToast = false; }, 4000);
                }
            } catch (err) {
                console.error(err);
                this.toastMessage = 'Terjadi kesalahan saat mereset password.';
                this.showToast = true;
                setTimeout(() => { this.showToast = false; }, 4000);
            }
        }
    }));
});
