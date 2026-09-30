/**
 * SILANI POLMAN - Admin Script
 */
document.addEventListener('DOMContentLoaded', function () {
  // 1. Live WITA Clock
  const clockEl = document.getElementById('admin_live_clock');
  if (clockEl) {
    function updateClock() {
      const now = new Date();
      // Use local or explicit WITA
      const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WITA';
      clockEl.textContent = timeStr;
    }
    updateClock();
    setInterval(updateClock, 1000);
  }

  // 2. Modal open & close helper
  window.openModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('active');
    }
  };

  window.closeModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove('active');
    }
  };

  // Close modal when clicking on backdrop
  document.querySelectorAll('.admin-modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', function (e) {
      if (e.target === this) {
        this.classList.remove('active');
      }
    });
  });

  // 3. Confirm Delete
  window.confirmDelete = function (message = 'Yakin ingin menghapus data ini?') {
    return confirm(message);
  };

  // 4. Sidebar mobile toggle with backdrop
  const toggleBtn = document.getElementById('sidebar_toggle_btn');
  const sidebar = document.querySelector('.admin-sidebar');
  const backdrop = document.getElementById('sidebar_backdrop');

  function openSidebar() {
    sidebar.classList.add('open');
    if (backdrop) backdrop.classList.add('active');
  }

  function closeSidebar() {
    sidebar.classList.remove('open');
    if (backdrop) backdrop.classList.remove('active');
  }

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', function () {
      if (sidebar.classList.contains('open')) {
        closeSidebar();
      } else {
        openSidebar();
      }
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', closeSidebar);
  }

  // Close sidebar on link click on small screens
  if (sidebar) {
    sidebar.querySelectorAll('.sidebar-link').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 900) {
          closeSidebar();
        }
      });
    });
  }
});
