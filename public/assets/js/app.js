/*!
 * Ruang Belajar — Nonformal UP SKILLING Online Academy & LMS
 * Author    : Muhammad Ikhsan Habibie
 * Copyright : Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
document.addEventListener('DOMContentLoaded', () => {
  // Registration page dynamic ID Peserta / ID Tutor toggle
  const regRoleSelect = document.getElementById('regRoleType');
  const regIdentityLabel = document.getElementById('regIdentityLabel');
  const regIdentityInput = document.getElementById('regIdentity');
  const regUsernameInput = document.getElementById('regUsername');
  const regEntryYearGroup = document.getElementById('regEntryYearGroup');

  if (regRoleSelect) {
    const syncRegRole = () => {
      const isDosen = regRoleSelect.value === 'dosen';
      if (regIdentityLabel) {
        regIdentityLabel.innerHTML = (isDosen ? 'ID Tutor' : 'ID Peserta') + ' <span class="text-danger">*</span>';
      }
      if (regIdentityInput) {
        regIdentityInput.placeholder = isDosen ? 'Contoh: TUTOR-202601' : 'Contoh: RB202601099';
      }
      if (regEntryYearGroup) {
        regEntryYearGroup.style.display = isDosen ? 'none' : '';
      }
    };
    regRoleSelect.addEventListener('change', syncRegRole);
    syncRegRole();
  }

  if (regIdentityInput && regUsernameInput) {
    let manualUsername = regUsernameInput.value.trim() !== '';
    regUsernameInput.addEventListener('input', () => {
      manualUsername = regUsernameInput.value.trim() !== '';
    });
    regIdentityInput.addEventListener('input', () => {
      if (!manualUsername) {
        regUsernameInput.value = regIdentityInput.value.trim();
      }
    });
  }

  // Quick button "Tandai Semua Hadir" on attendance form
  const markAllPresentBtn = document.getElementById('btn-mark-all-present');
  if (markAllPresentBtn) {
    markAllPresentBtn.addEventListener('click', () => {
      document.querySelectorAll('select.att-status-select').forEach((sel) => {
        sel.value = 'present';
      });
    });
  }

  // Live grade preview calculator on grades/manage
  const scoreInputs = document.querySelectorAll('.grade-comp-input');
  if (scoreInputs.length > 0) {
    const convertScore = (num) => {
      if (num >= 85) return { letter: 'A', point: '4.00', badge: 'bg-success' };
      if (num >= 80) return { letter: 'A-', point: '3.70', badge: 'bg-success' };
      if (num >= 75) return { letter: 'B+', point: '3.30', badge: 'bg-primary' };
      if (num >= 70) return { letter: 'B', point: '3.00', badge: 'bg-primary' };
      if (num >= 65) return { letter: 'B-', point: '2.70', badge: 'bg-info text-dark' };
      if (num >= 60) return { letter: 'C+', point: '2.30', badge: 'bg-info text-dark' };
      if (num >= 55) return { letter: 'C', point: '2.00', badge: 'bg-warning text-dark' };
      if (num >= 45) return { letter: 'D', point: '1.00', badge: 'bg-warning text-dark' };
      return { letter: 'E', point: '0.00', badge: 'bg-danger' };
    };

    const recalcRow = (tr) => {
      const a = parseFloat(tr.querySelector('[data-comp="assignment"]')?.value || '0') || 0;
      const q = parseFloat(tr.querySelector('[data-comp="quiz"]')?.value || '0') || 0;
      const m = parseFloat(tr.querySelector('[data-comp="midterm"]')?.value || '0') || 0;
      const f = parseFloat(tr.querySelector('[data-comp="final"]')?.value || '0') || 0;

      const numeric = (0.2 * a) + (0.15 * q) + (0.3 * m) + (0.35 * f);
      const conv = convertScore(numeric);

      const numCell = tr.querySelector('.grade-numeric-preview');
      const letterCell = tr.querySelector('.grade-letter-preview');
      const pointCell = tr.querySelector('.grade-point-preview');

      if (numCell) numCell.textContent = numeric.toFixed(2);
      if (letterCell) {
        letterCell.textContent = conv.letter;
        letterCell.className = 'badge grade-letter-preview ' + conv.badge;
      }
      if (pointCell) pointCell.textContent = conv.point;
    };

    scoreInputs.forEach((input) => {
      input.addEventListener('input', () => {
        const tr = input.closest('tr');
        if (tr) recalcRow(tr);
      });
    });
  }
});
