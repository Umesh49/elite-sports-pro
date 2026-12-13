// Create alert container on page load
document.addEventListener('DOMContentLoaded', function () {
  if (!document.getElementById('custom-alert-container')) {
    const container = document.createElement('div');
    container.id = 'custom-alert-container';
    document.body.appendChild(container); // Styles handled in CSS
  }
});

// Show custom alert
function showAlert(message, type = 'info', duration = 5000) {
  const container = document.getElementById('custom-alert-container');
  if (!container) return;

  const alert = document.createElement('div');
  alert.className = `custom-alert-box custom-alert-${type}`;

  const icons = {
    success: 'fa-check-circle',
    error: 'fa-exclamation-circle',
    warning: 'fa-exclamation-triangle',
    info: 'fa-info-circle'
  };

  const icon = icons[type] || icons.info;

  // Use specific icon classes defined in CSS for colors

  alert.innerHTML = `
      <i class="fas ${icon} custom-alert-icon custom-alert-icon-${type}"></i>
      <div class="custom-alert-text">
        ${escapeHtml(message)}
      </div>
      <button onclick="this.parentElement.remove()" class="custom-alert-close">
        ×
      </button>
  `;

  container.appendChild(alert);

  if (duration > 0) {
    setTimeout(() => {
      alert.style.animation = 'slideOutRight 0.3s ease-out';
      setTimeout(() => alert.remove(), 300);
    }, duration);
  }
}

// ... internal helpers ...
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

function showSuccess(message, duration = 5000) { showAlert(message, 'success', duration); }
function showError(message, duration = 5000) { showAlert(message, 'error', duration); }
function showWarning(message, duration = 5000) { showAlert(message, 'warning', duration); }
function showInfo(message, duration = 5000) { showAlert(message, 'info', duration); }

function showConfirm(message, confirmText = 'Confirm', cancelText = 'Cancel') {
  return new Promise((resolve) => {
    const overlay = document.createElement('div');
    overlay.className = 'confirm-modal-overlay';

    const dialog = document.createElement('div');
    dialog.className = 'confirm-modal-dialog';

    dialog.innerHTML = `
      <div class="confirm-modal-content">
        <div class="confirm-modal-icon-container">
          <i class="fas fa-exclamation-triangle confirm-modal-icon"></i>
          <h3 class="confirm-modal-title">Confirm Action</h3>
        </div>
        <p class="confirm-modal-text">
          ${escapeHtml(message)}
        </p>
      </div>
      <div class="confirm-modal-actions">
        <button class="confirm-btn-cancel">${escapeHtml(cancelText)}</button>
        <button class="confirm-btn-ok">${escapeHtml(confirmText)}</button>
      </div>
    `;

    overlay.appendChild(dialog);
    document.body.appendChild(overlay);

    const cancelBtn = dialog.querySelector('.confirm-btn-cancel');
    const okBtn = dialog.querySelector('.confirm-btn-ok');

    const cleanup = () => {
      overlay.style.animation = 'fadeOut 0.2s ease-out';
      dialog.style.animation = 'scaleOut 0.2s ease-out';
      setTimeout(() => overlay.remove(), 200);
    };

    cancelBtn.addEventListener('click', () => { cleanup(); resolve(false); });
    okBtn.addEventListener('click', () => { cleanup(); resolve(true); });
    overlay.addEventListener('click', (e) => { if (e.target === overlay) { cleanup(); resolve(false); } });

    const handleEscape = (e) => {
      if (e.key === 'Escape') {
        cleanup();
        resolve(false);
        document.removeEventListener('keydown', handleEscape);
      }
    };
    document.addEventListener('keydown', handleEscape);
    setTimeout(() => okBtn.focus(), 100);
  });
}
