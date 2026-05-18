// Admin JavaScript for Art Fitness Club

document.addEventListener('DOMContentLoaded', function() {
    
    // ========== SIDEBAR TOGGLE ==========
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
        });
    }

    // ========== AUTO HIDE ALERTS ==========
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 4000);
    });

    // ========== CONFIRM DELETE ==========
    const deleteButtons = document.querySelectorAll('.btn-delete, [data-confirm]');
    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm') || 'Ești sigur că vrei să ștergi acest element?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // ========== DATA TABLES SEARCH ==========
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = document.querySelector('.admin-table tbody');
            if (table) {
                const rows = table.querySelectorAll('tr');
                rows.forEach(function(row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            }
        });
    }

    // ========== STATS COUNTER ANIMATION ==========
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(function(el) {
        const target = parseInt(el.getAttribute('data-target') || el.textContent);
        if (!isNaN(target)) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(function() {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = Math.floor(current);
            }, 30);
        }
    });

    // ========== FORM VALIDATION ==========
    const adminForms = document.querySelectorAll('.admin-form');
    adminForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    valid = false;
                } else {
                    field.classList.remove('error');
                }
            });
            if (!valid) {
                e.preventDefault();
                showNotification('Completați toate câmpurile obligatorii!', 'error');
            }
        });
    });

    // ========== NOTIFICATION SYSTEM ==========
    window.showNotification = function(message, type) {
        type = type || 'info';
        const notification = document.createElement('div');
        notification.className = 'admin-notification notification-' + type;
        notification.innerHTML = '<span>' + message + '</span><button onclick="this.parentElement.remove()">×</button>';
        
        let container = document.getElementById('notificationContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notificationContainer';
            container.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;';
            document.body.appendChild(container);
        }
        container.appendChild(notification);
        
        setTimeout(function() {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    };

    // ========== SELECT ALL CHECKBOXES ==========
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(function(cb) {
                cb.checked = selectAll.checked;
            });
        });
    }

    // ========== FILTER BY STATUS ==========
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('.admin-table tbody tr');
            rows.forEach(function(row) {
                if (!value) {
                    row.style.display = '';
                } else {
                    const statusCell = row.querySelector('.status-badge');
                    if (statusCell && statusCell.textContent.toLowerCase().includes(value)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    }

    // ========== PRINT REPORT ==========
    const printBtn = document.getElementById('printReport');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            window.print();
        });
    }

    // ========== EXPORT CSV ==========
    const exportBtn = document.getElementById('exportCSV');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            const table = document.querySelector('.admin-table');
            if (!table) return;
            
            let csv = [];
            const rows = table.querySelectorAll('tr');
            rows.forEach(function(row) {
                const cols = row.querySelectorAll('td, th');
                const rowData = Array.from(cols).map(function(col) {
                    return '"' + col.textContent.trim().replace(/"/g, '""') + '"';
                });
                csv.push(rowData.join(','));
            });
            
            const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'raport_' + new Date().toISOString().slice(0,10) + '.csv';
            link.click();
        });
    }

    // ========== TOGGLE PASSWORD ==========
    const togglePasswords = document.querySelectorAll('.toggle-password');
    togglePasswords.forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
                this.textContent = input.type === 'password' ? '👁' : '🔒';
            }
        });
    });

    // ========== DYNAMIC CHART (simple bars) ==========
    const chartContainer = document.getElementById('simpleChart');
    if (chartContainer) {
        const data = JSON.parse(chartContainer.getAttribute('data-values') || '[]');
        const labels = JSON.parse(chartContainer.getAttribute('data-labels') || '[]');
        
        if (data.length > 0) {
            const max = Math.max(...data);
            let html = '<div class="simple-chart">';
            data.forEach(function(val, i) {
                const height = max > 0 ? (val / max * 150) : 0;
                html += '<div class="chart-bar-wrap">';
                html += '<div class="chart-bar" style="height:' + height + 'px" title="' + val + '"></div>';
                html += '<div class="chart-label">' + (labels[i] || '') + '</div>';
                html += '</div>';
            });
            html += '</div>';
            chartContainer.innerHTML = html;
        }
    }

    // ========== SESSION SEATS VALIDATION ==========
    const seatsInput = document.getElementById('locuri_disponibile');
    const maxCapInput = document.getElementById('capacitate_maxima');
    if (seatsInput && maxCapInput) {
        seatsInput.addEventListener('change', function() {
            const seats = parseInt(this.value);
            const max = parseInt(maxCapInput.value);
            if (!isNaN(max) && seats > max) {
                showNotification('Locurile disponibile nu pot depăși capacitatea maximă!', 'error');
                this.value = max;
            }
        });
    }

    // ========== DATE VALIDATION ==========
    const startDate = document.getElementById('data_start');
    const endDate = document.getElementById('data_expirare');
    if (startDate && endDate) {
        endDate.addEventListener('change', function() {
            if (startDate.value && this.value < startDate.value) {
                showNotification('Data de expirare nu poate fi înainte de data de start!', 'error');
                this.value = '';
            }
        });
    }

    // ========== REAL TIME CLOCK IN ADMIN ==========
    const clockEl = document.getElementById('adminClock');
    if (clockEl) {
        function updateClock() {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('ro-RO');
        }
        updateClock();
        setInterval(updateClock, 1000);
    }

    // ========== TABS ==========
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const target = this.getAttribute('data-tab');
            tabButtons.forEach(function(b) { b.classList.remove('active'); });
            document.querySelectorAll('.tab-content').forEach(function(t) { t.classList.remove('active'); });
            this.classList.add('active');
            const targetEl = document.getElementById(target);
            if (targetEl) targetEl.classList.add('active');
        });
    });

    console.log('Art Fitness Club - Admin Panel initialized');
});