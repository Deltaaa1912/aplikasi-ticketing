/**
 * Profile Page Alpine.js State Component
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('profilePage', () => ({
        editingProfile: false,
        showPasswordForm: false,
        showToast: false,
        heatmap: Array.from({ length: 28 }, () => Math.floor(Math.random() * 5)),
        preferences: [
            { key: 'emailNew', label: 'Notifikasi Tiket Baru', desc: 'Terima email saat tiket baru masuk ke sistem', on: true },
            { key: 'emailUpdate', label: 'Update Status Tiket', desc: 'Notifikasi saat status tiket berubah', on: true },
            { key: 'emailSla', label: 'Peringatan SLA', desc: 'Alert ketika tiket mendekati batas waktu SLA', on: true },
            { key: 'emailAssign', label: 'Penugasan kepada Saya', desc: 'Notifikasi ketika tiket ditugaskan ke saya', on: false },
            { key: 'push', label: 'Push Notifikasi Browser', desc: 'Notifikasi langsung saat aplikasi terbuka di browser', on: false }
        ],

        togglePref(pref) {
            pref.on = !pref.on;
        },

        savePreferences() {
            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 2500);
        }
    }));
});
