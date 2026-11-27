/**
 * Ticket Management Alpine.js State Component (With Zammad Workspace Support)
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('ticketManagement', () => ({
        viewMode: 'table',
        activeModal: null,
        selectedTicket: null,
        deleteFormAction: null,
        deleteTicketNumber: '',
        createForm: {
            user_id: '',
            apps_id: '',
            feature_id: '',
            trouble_category_id: '',
            priority: 'medium',
            pic_id: '',
            description: ''
        },
        createPelaporSearch: '',
        showCreatePelaporDropdown: false,
        get filteredCreateUsers() {
            const q = (this.createPelaporSearch || '').trim().toLowerCase();
            if (!q) return [];
            return (window.allUsersData || []).filter(u =>
                (u.nama || '').toLowerCase().includes(q) ||
                (u.email || '').toLowerCase().includes(q)
            ).slice(0, 8);
        },
        selectCreatePelapor(user) {
            this.createForm.user_id = user.id;
            this.createPelaporSearch = user.nama;
            this.showCreatePelaporDropdown = false;
        },
        statusForm: {
            status: 'open',
            priority: 'medium',
            pic_id: '',
            note: ''
        },
        fastForm: {
            status: 'open',
            priority: 'medium',
            pic_id: '',
            note: ''
        },
        isSavingFastUpdate: false,

        // Custom UI Toast State
        toast: {
            show: false,
            message: '',
            type: 'success'
        },
        showToast(msg, type = 'success') {
            this.toast.message = msg;
            this.toast.type = type;
            this.toast.show = true;
            setTimeout(() => {
                this.toast.show = false;
            }, 4000);
        },

        formatSlaDuration(totalMinutes) {
            const mins = parseInt(totalMinutes) || 120;
            const days = Math.floor(mins / 1440);
            const remAfterDays = mins % 1440;
            const hours = Math.floor(remAfterDays / 60);
            const remMins = remAfterDays % 60;

            const parts = [];
            if (days > 0) parts.push(`${days} Hari`);
            if (hours > 0) parts.push(`${hours} Jam`);
            if (remMins > 0 || parts.length === 0) parts.push(`${remMins} Menit`);
            return parts.join(' ');
        },

        chatMessages: [],
        newMessage: '',
        chatAttachment: null,
        chatAttachmentName: '',
        isInternalNote: false,
        isSendingMessage: false,
        isLoadingChat: false,
        chatPollTimer: null,
        contextMenu: { show: false, x: 0, y: 0, msg: null },
        deleteModal: { show: false, msg: null },
        editingMessage: null,
        editModalText: '',
        isSavingEdit: false,

        openChatContextMenu(event, msg) {
            if (this.isPicReadOnly() || this.selectedTicket?.status === 'closed') return;
            const x = Math.min(event.clientX, window.innerWidth - 220);
            const y = Math.min(event.clientY, window.innerHeight - 230);
            this.contextMenu = { show: true, x: Math.max(10, x), y: Math.max(10, y), msg };
        },

        closeChatContextMenu() {
            this.contextMenu.show = false;
        },

        canUnsendMsg(msg) {
            if (!msg?.can_modify || msg?.is_deleted_for_all) return false;
            if (!msg.created_at_ms) return !!msg.can_unsend;
            return (Date.now() - msg.created_at_ms) <= 120000;
        },

        canDeleteForAllMsg(msg) {
            if (!msg?.can_modify || msg?.is_deleted_for_all) return false;
            if (!msg.created_at_ms) return !!msg.can_delete_for_all;
            return (Date.now() - msg.created_at_ms) <= 300000;
        },

        openDeleteModal(msg) {
            this.closeChatContextMenu();
            if (!msg?.id) return;
            this.deleteModal = { show: true, msg };
        },

        closeDeleteModal() {
            this.deleteModal = { show: false, msg: null };
        },

        startEditMessage(msg) {
            if (!msg?.can_modify || msg?.is_deleted_for_all) return;
            this.closeChatContextMenu();
            this.editingMessage = msg;
            this.editModalText = msg.message || '';
            this.$nextTick(() => {
                const el = this.$refs.editModalInput;
                if (el) el.focus();
            });
        },

        cancelEditMessage() {
            this.editingMessage = null;
            this.editModalText = '';
        },

        async saveEditMessage() {
            if (!this.editingMessage?.id || !this.editModalText.trim() || !this.selectedTicket?.id || this.isSavingEdit) return;
            this.isSavingEdit = true;
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(`/tickets/${this.selectedTicket.id}/messages/${this.editingMessage.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message: this.editModalText.trim() })
                });
                const data = await res.json();
                if (data.success) {
                    this.cancelEditMessage();
                    this.showToast(data.message || 'Pesan berhasil diperbarui!', 'success');
                    await this.fetchChatMessages();
                } else {
                    this.showToast(data.message || 'Gagal mengedit pesan.', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan saat mengedit pesan.', 'error');
            } finally {
                this.isSavingEdit = false;
            }
        },

        async unsendMessage(msg) {
            await this.deleteMessage(msg, 'unsend');
        },

        async deleteMessage(msg, mode = 'unsend') {
            this.closeChatContextMenu();
            this.closeDeleteModal();
            if (!msg?.id || !this.selectedTicket?.id) return;
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(`/tickets/${this.selectedTicket.id}/messages/${msg.id}?mode=${encodeURIComponent(mode)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (data.success) {
                    this.showToast(data.message || 'Pesan berhasil dihapus!', 'success');
                    await this.fetchChatMessages();
                } else {
                    this.showToast(data.message || 'Gagal memproses pesan.', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan saat memproses pesan.', 'error');
            }
        },

        handleChatFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;
            if (file.size > 10 * 1024 * 1024) {
                this.showToast('Ukuran file maksimal 10 MB!', 'warning');
                event.target.value = '';
                return;
            }
            this.chatAttachment = file;
            this.chatAttachmentName = file.name;
        },

        clearChatAttachment() {
            this.chatAttachment = null;
            this.chatAttachmentName = '';
            document.querySelectorAll('.staff-chat-file-input').forEach(el => { el.value = ''; });
        },

        async init() {
            const urlParams = new URLSearchParams(window.location.search);
            const openWorkspaceNumber = urlParams.get('open_workspace');
            if (openWorkspaceNumber) {
                this.openWorkspaceByNumber(openWorkspaceNumber);
            }

            window.addEventListener('open-ticket-number', (e) => {
                if (e.detail) {
                    this.openWorkspaceByNumber(e.detail);
                }
            });
        },

        openWorkspaceByNumber(ticketNumber) {
            let foundTicket = (window.allTicketsData || []).find(t => t.ticket_number === ticketNumber || t.id === ticketNumber);
            if (foundTicket) {
                if (window.currentUser?.role === 'supervisi') {
                    this.openStatusModal(foundTicket);
                } else {
                    this.openZammadWorkspace(foundTicket);
                }
            } else {
                fetch(`/tickets/${ticketNumber}`, { headers: { 'Accept': 'application/json' } })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.ticket) {
                            if (window.currentUser?.role === 'supervisi') {
                                this.openStatusModal(data.ticket);
                            } else {
                                this.openZammadWorkspace(data.ticket);
                            }
                        }
                    })
                    .catch(console.error);
            }
        },

        async openZammadWorkspace(ticket) {
            if (window.currentUser?.role === 'supervisi') {
                this.openStatusModal(ticket);
                return;
            }
            this.selectedTicket = ticket;
            this.viewMode = 'zammad';
            this.activeModal = null;
            this.fastForm = {
                status: ticket.status || 'open',
                priority: ticket.priority || 'medium',
                pic_id: ticket.pic_id || '',
                note: ''
            };
            this.chatMessages = [];
            this.newMessage = '';
            this.isInternalNote = false;
            window.dispatchEvent(new CustomEvent('ticket-opened', { detail: ticket }));
            await this.fetchChatMessages();
            this.startChatPolling();
            this.scrollToBottom();
        },

        getSlaInfo(ticket) {
            if (!ticket) return { totalMins: 60, totalFormatted: '60 Menit', remainingText: '-', percent: 0, deadlineText: '-', isOverdue: false, isFinished: false, isMet: false };
            
            const totalMins = ticket.sla_policy?.response_time_minutes 
                || ticket.sla_policy?.resolution_time_minutes 
                || ticket.category?.target_sla_minutes 
                || (ticket.priority === 'urgent' ? 60 : (ticket.priority === 'high' ? 240 : (ticket.priority === 'medium' ? 480 : 1440)));

            const startTime = ticket.waktu_awal ? new Date(ticket.waktu_awal) : (ticket.created_at ? new Date(ticket.created_at) : new Date());
            const deadlineTime = new Date(startTime.getTime() + totalMins * 60 * 1000);
            const now = new Date();
            const status = (ticket.status || '').toLowerCase();
            const isFinished = ['resolved', 'closed'].includes(status);
            const endTime = ticket.waktu_selesai ? new Date(ticket.waktu_selesai) : now;

            const isMet = isFinished && (endTime <= deadlineTime);

            const diffMs = deadlineTime - now;
            const diffMins = Math.floor(diffMs / (1000 * 60));
            const elapsedMins = Math.max(0, Math.floor((now - startTime) / (1000 * 60)));

            let percent = Math.min(100, Math.max(0, Math.round((elapsedMins / totalMins) * 100)));
            if (isFinished) percent = 100;

            const isOverdue = diffMs < 0 && !isFinished;

            let remainingText = '';
            if (isFinished) {
                remainingText = isMet ? '✓ SLA Terpenuhi' : '⚠ Melewati SLA';
            } else if (isOverdue) {
                const absMins = Math.abs(diffMins);
                remainingText = absMins >= 60 ? `Terlampaui ${Math.floor(absMins/60)} Jam ${absMins%60} Mnt` : `Terlampaui ${absMins} Menit`;
            } else {
                remainingText = diffMins >= 60 ? `Tersisa ${Math.floor(diffMins/60)} Jam ${diffMins%60} Mnt` : `Tersisa ${diffMins} Menit`;
            }

            const deadlineText = deadlineTime.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
            const totalFormatted = totalMins >= 60 ? `${Math.floor(totalMins/60)} Jam${totalMins%60 > 0 ? ' '+(totalMins%60)+' Mnt' : ''}` : `${totalMins} Menit`;

            return {
                totalMins,
                totalFormatted,
                remainingText,
                percent,
                deadlineText,
                isOverdue,
                isFinished,
                isMet
            };
        },

        getAssigneeSubtitle(ticket) {
            if (!ticket || !ticket.pic) return 'Menunggu Penugasan PIC';
            if (ticket.pic.app && ticket.pic.app.nama) {
                return `PIC Support — ${ticket.pic.app.nama}`;
            }
            if (ticket.app && ticket.app.nama) {
                return `PIC Support — ${ticket.app.nama}`;
            }
            return 'IT Support Officer';
        },

        getQueueDepartemen(ticket) {
            if (!ticket) return 'Support-Ops & Enterprise Apps';
            if (ticket.app && ticket.app.nama) {
                return `Support-Ops — ${ticket.app.nama}`;
            }
            if (ticket.pic && ticket.pic.app && ticket.pic.app.nama) {
                return `Support-Ops — ${ticket.pic.app.nama}`;
            }
            return 'Support-Ops & Layanan Umum';
        },

        getKanalPelaporan(ticket) {
            if (!ticket) return '🌐 Customer Web Portal (SSO Verified)';
            
            const channel = ticket.kanal_pelaporan;
            if (channel === 'chatbot_ai') {
                return '🤖 Apps Layanan (Chatbot AI)';
            }
            if (channel === 'internal_desk') {
                return '🖥️ Direct Service Desk (Internal Ticket)';
            }
            if (channel === 'web_portal') {
                return '🌐 Customer Web Portal (SSO Verified)';
            }

            // Fallback untuk tiket lama sebelum kolom kanal_pelaporan:
            const descriptionLower = (ticket.description || '').toLowerCase();
            const hasChatbotHistory = (ticket.status_histories || []).some(h => (h.note || '').toLowerCase().includes('chatbot') || (h.note || '').toLowerCase().includes('order pool'));
            if (hasChatbotHistory || descriptionLower.includes('chatbot')) {
                return '🤖 Apps Layanan (Chatbot AI)';
            }
            if (ticket.user && (ticket.user.role === 'admin' || ticket.user.role === 'pic')) {
                return '🖥️ Direct Service Desk (Internal Ticket)';
            }

            return '🌐 Customer Web Portal (SSO Verified)';
        },

        closeZammadWorkspace() {
            this.stopChatPolling();
            this.viewMode = 'table';
            this.selectedTicket = null;
            window.dispatchEvent(new CustomEvent('ticket-closed'));
        },

        isPicReadOnly() {
            if (window.currentUser?.role !== 'pic') return false;
            if (!this.selectedTicket) return false;
            const assignedUserId = this.selectedTicket.pic?.user_id;
            return String(assignedUserId) !== String(window.currentUser.id);
        },

        canPicClaimSelectedTicket() {
            if (!this.selectedTicket || this.selectedTicket.pic_id || this.selectedTicket.status !== 'open') return false;
            if (window.currentUser?.role !== 'pic') return true;
            if (window.currentUser?.has_all_apps) return true;
            const allowedApps = (window.currentUser?.pic_apps_ids || []).map(String);
            return allowedApps.includes(String(this.selectedTicket.apps_id));
        },

        isFastUpdateDisabled() {
            if (this.isPicReadOnly()) return true;
            if (window.currentUser?.role === 'pic' && (this.selectedTicket?.status || '').toLowerCase() === 'closed') return true;
            return false;
        },

        async saveFastUpdate() {
            if (!this.selectedTicket?.id) return;
            if (this.isPicReadOnly()) {
                this.showToast('Akses Ditolak! Anda hanya dapat meng-update tiket yang ditugaskan kepada Anda.', 'warning');
                return;
            }
            if (window.currentUser?.role === 'pic' && (this.selectedTicket?.status || '').toLowerCase() === 'closed') {
                this.showToast('Akses Ditolak! Tiket yang sudah ditutup (Closed) tidak dapat di-update oleh PIC.', 'warning');
                return;
            }
            this.isSavingFastUpdate = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                    || '{{ csrf_token() }}';
                const res = await fetch(`/tickets/${this.selectedTicket.id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(this.fastForm)
                });
                const data = await res.json();
                if (data.success && data.ticket) {
                    this.selectedTicket = data.ticket;
                    if (Array.isArray(window.allTicketsData)) {
                        const idx = window.allTicketsData.findIndex(t => t.id === data.ticket.id);
                        if (idx !== -1) {
                            window.allTicketsData[idx] = { ...window.allTicketsData[idx], ...data.ticket };
                        }
                    }
                    this.fastForm.note = '';
                    this.showToast(data.message || 'Status tiket berhasil diperbarui!', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 800);
                } else {
                    this.showToast(data.message || 'Gagal memperbarui status tiket.', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan saat meng-update tiket.', 'error');
            } finally {
                this.isSavingFastUpdate = false;
            }
        },

        isAcceptingTask: false,
        async acceptTask(ticketId = null) {
            const targetId = ticketId || this.selectedTicket?.id;
            if (!targetId) return;
            this.isAcceptingTask = true;
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(`/tickets/${targetId}/accept-task`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (data.success && data.ticket) {
                    this.selectedTicket = data.ticket;
                    if (this.fastForm) {
                        this.fastForm.status = data.ticket.status;
                    }
                    this.showToast(data.message || 'Task berhasil dikonfirmasi!', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showToast(data.message || 'Gagal mengonfirmasi task.', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan saat mengonfirmasi task.', 'error');
            } finally {
                this.isAcceptingTask = false;
            }
        },

        isClaimingTask: false,
        async claimTask(ticketId, ticketNumber) {
            if (this.isClaimingTask) return;
            const tNum = ticketNumber || 'tersebut';
            this.isClaimingTask = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(`/tickets/${ticketId}/claim-task`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const data = await res.json();
                if (data.success) {
                    this.showToast(data.message || `Berhasil meng-klaim tiket #${tNum}!`, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showToast(data.message || 'Gagal meng-klaim task.', 'error');
                    if (res.status === 409) {
                        setTimeout(() => window.location.reload(), 1500);
                    }
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan jaringan saat meng-klaim task.', 'error');
            } finally {
                this.isClaimingTask = false;
            }
        },

        async openDetail(ticket) {
            this.selectedTicket = ticket;
            this.activeModal = 'detail';
            this.chatMessages = [];
            this.newMessage = '';
            this.isInternalNote = false;
            await this.fetchChatMessages();
            this.startChatPolling();
        },

        scrollToBottom() {
            setTimeout(() => {
                const containers = document.querySelectorAll('.chat-scroll-container');
                containers.forEach(c => {
                    c.scrollTop = c.scrollHeight;
                });
            }, 100);
        },

        async fetchChatMessages() {
            if (!this.selectedTicket?.id) return;
            if (this.isPicReadOnly()) {
                this.chatMessages = [];
                return;
            }
            try {
                const res = await fetch(`/tickets/${this.selectedTicket.id}/messages`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    const prevCount = this.chatMessages.length;
                    this.chatMessages = data.messages;
                    if (data.messages.length > prevCount) {
                        this.scrollToBottom();
                    }
                }
            } catch (err) {
                console.error(err);
            }
        },

        startChatPolling() {
            this.stopChatPolling();
            if (this.isPicReadOnly()) return;
            this.chatPollTimer = setInterval(() => {
                if ((this.activeModal === 'detail' || this.viewMode === 'zammad') && this.selectedTicket?.id) {
                    this.fetchChatMessages();
                } else {
                    this.stopChatPolling();
                }
            }, 3000);
        },

        stopChatPolling() {
            if (this.chatPollTimer) {
                clearInterval(this.chatPollTimer);
                this.chatPollTimer = null;
            }
        },

        replyingToMessage: null,

        chatFilter: 'all',
        chatTab: 'public',

        setChatTab(tab) {
            this.chatTab = tab;
            this.isInternalNote = (tab === 'internal');
        },

        insertQuickTemplate(key) {
            if (key === 'screenshot') {
                const text = "Halo, mohon bantuannya untuk dapat melampirkan atau mengirimkan screenshot/tangkapan layar pesan error yang tampil pada layar Anda.";
                this.newMessage = this.newMessage ? this.newMessage + ' ' + text : text;
            } else if (key === 'clear_cache') {
                const text = "Halo, boleh dicoba terlebih dahulu untuk melakukan clear cache & cookies browser, atau coba login kembali dengan membuka tab Incognito / Private Browsing.";
                this.newMessage = this.newMessage ? this.newMessage + ' ' + text : text;
            }
        },

        async quickUpdateStatus(newStatus) {
            if (!this.selectedTicket?.id) return;
            if (this.isPicReadOnly()) {
                this.showToast('Akses Ditolak! Anda hanya dapat meng-update tiket yang ditugaskan kepada Anda.', 'warning');
                return;
            }
            if (window.currentUser?.role === 'pic' && (this.selectedTicket?.status || '').toLowerCase() === 'closed') {
                this.showToast('Akses Ditolak! Tiket yang sudah ditutup (Closed) tidak dapat di-update oleh PIC.', 'warning');
                return;
            }
            
            const noteText = newStatus === 'escalated' 
                ? 'Tiket dieskalasi ke tim Tier-2 oleh PIC.' 
                : 'Tiket ditandai Resolved oleh PIC.';

            this.fastForm.status = newStatus;
            this.fastForm.note = noteText;
            await this.saveFastUpdate();
        },

        setReply(msg) {
            this.replyingToMessage = {
                id: msg.id || null,
                sender_name: msg.sender_name || msg.user?.nama || 'Pelapor',
                message: (msg.message || msg.description || '').substring(0, 100)
            };
            this.$nextTick(() => {
                const el = this.activeModal === 'detail' ? this.$refs.modalChatInput : this.$refs.workspaceChatInput;
                if (el) el.focus();
            });
        },

        cancelReply() {
            this.replyingToMessage = null;
        },

        async sendMessage() {
            if ((!this.newMessage.trim() && !this.chatAttachment) || !this.selectedTicket?.id) return;
            if (this.selectedTicket?.status === 'closed') {
                this.showToast('Akses Ditolak! Tiket ini telah ditutup (Closed). Percakapan telah selesai dan tidak dapat menerima pesan baru.', 'warning');
                return;
            }
            if (this.isPicReadOnly()) {
                this.showToast('Akses Ditolak! Anda hanya dapat mengirim pesan pada tiket yang ditugaskan kepada Anda.', 'warning');
                return;
            }
            this.isSendingMessage = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                    || '{{ csrf_token() }}';
                const formData = new FormData();
                formData.append('message', this.newMessage.trim());
                formData.append('is_internal', this.isInternalNote ? '1' : '0');
                if (this.replyingToMessage?.id) {
                    formData.append('reply_to_id', this.replyingToMessage.id);
                }
                if (this.chatAttachment) {
                    formData.append('attachment', this.chatAttachment);
                }

                const res = await fetch(`/tickets/${this.selectedTicket.id}/messages`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    this.newMessage = '';
                    this.clearChatAttachment();
                    this.replyingToMessage = null;
                    await this.fetchChatMessages();
                    this.scrollToBottom();
                } else {
                    this.showToast(data.message || 'Gagal mengirim pesan.', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan saat mengirim pesan.', 'error');
            } finally {
                this.isSendingMessage = false;
            }
        },

        openStatusModal(ticket) {
            if (window.currentUser?.role === 'supervisi') {
                const status = (ticket?.status || '').toLowerCase();
                if (!['resolved', 'unresolved'].includes(status)) {
                    this.showToast('Akses Ditolak! Supervisi hanya dapat meng-update status pada tiket yang berstatus Resolved atau Unresolved.', 'warning');
                    this.openDetail(ticket);
                    return;
                }
            }
            this.selectedTicket = ticket;
            this.statusForm = {
                status: ticket.status,
                priority: ticket.priority || 'medium',
                pic_id: ticket.pic_id || '',
                note: ''
            };
            this.activeModal = 'status';
        },

        confirmDeleteTicket(actionUrl, ticketNumber) {
            this.deleteFormAction = actionUrl;
            this.deleteTicketNumber = ticketNumber;
            this.activeModal = 'delete';
        },

        closeModal() {
            this.stopChatPolling();
            this.activeModal = null;
            if (this.viewMode !== 'zammad') {
                this.selectedTicket = null;
            }
            this.deleteFormAction = null;
            this.deleteTicketNumber = '';
            this.createForm = {
                user_id: '',
                apps_id: '',
                feature_id: '',
                trouble_category_id: '',
                priority: 'medium',
                pic_id: '',
                description: ''
            };
        }
    }));
});
