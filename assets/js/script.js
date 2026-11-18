/**
 * Rimba Rent - Client-side Interactive System (Authentic Traveloka UI/UX v5.0)
 */

// 1. Native <dialog> Modal Helpers & Light-Dismiss Fallback (modern-web-guidance: dialog)
function openModalById(dialogId) {
    const dialog = document.getElementById(dialogId);
    if (dialog && typeof dialog.showModal === 'function') {
        dialog.showModal();
    }
}

function closeModalById(dialogId) {
    const dialog = document.getElementById(dialogId);
    if (dialog && typeof dialog.close === 'function') {
        dialog.close();
    }
}

// 2. Traveloka Dual-Month Date Range Picker & Guest Stepper State
const HARI_PENDEK = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
const BULAN_PENDEK = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const BULAN_PANJANG = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

let calStartDate = null;
let calEndDate = null;
let calBaseYear = 2026;
let calBaseMonth = 10; // 0-indexed (10 = November)
let pickingStep = 'start';

let guestState = {
    adult: 2,
    child: 0,
    unit: 1
};

function toISODate(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

function parseISODate(str) {
    const parts = (str || '').split('-');
    if (parts.length !== 3) return new Date();
    return new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
}

function formatShortIndo(d) {
    return `${HARI_PENDEK[d.getDay()]}, ${d.getDate()} ${BULAN_PENDEK[d.getMonth()]}`;
}

function formatFullIndo(d) {
    return `${HARI_PENDEK[d.getDay()]}, ${d.getDate()} ${BULAN_PENDEK[d.getMonth()]} ${d.getFullYear()}`;
}

function initTravelokaOmniboxPickers() {
    const naikInput = document.getElementById('quick_tgl_naik');
    const turunInput = document.getElementById('quick_tgl_turun');
    if (!naikInput || !turunInput) return;

    calStartDate = parseISODate(naikInput.value);
    calEndDate = parseISODate(turunInput.value);
    if (calEndDate <= calStartDate) {
        calEndDate = new Date(calStartDate.getFullYear(), calStartDate.getMonth(), calStartDate.getDate() + 1);
    }
    calBaseYear = calStartDate.getFullYear();
    calBaseMonth = calStartDate.getMonth();

    syncDatePickerDisplay();
    renderDualCalendar();

    const quickPaketSelect = document.getElementById('quick_paket_id');
    if (quickPaketSelect) {
        quickPaketSelect.addEventListener('change', () => {
            const opt = quickPaketSelect.options[quickPaketSelect.selectedIndex];
            if (opt && opt.dataset.orang) {
                guestState.adult = parseInt(opt.dataset.orang, 10) || 2;
                syncGuestDisplay();
            }
        });
    }
    syncGuestDisplay();
}

function syncDatePickerDisplay() {
    const naikInput = document.getElementById('quick_tgl_naik');
    const turunInput = document.getElementById('quick_tgl_turun');
    const labelEl = document.getElementById('date-picker-label');
    const popInEl = document.getElementById('pop-checkin-text');
    const popOutEl = document.getElementById('pop-checkout-text');

    if (!calStartDate || !calEndDate) return;

    const diffMs = calEndDate.getTime() - calStartDate.getTime();
    const nights = Math.max(1, Math.round(diffMs / (1000 * 60 * 60 * 24)));

    if (naikInput) naikInput.value = toISODate(calStartDate);
    if (turunInput) turunInput.value = toISODate(calEndDate);
    if (labelEl) {
        labelEl.textContent = `${formatShortIndo(calStartDate)} - ${formatShortIndo(calEndDate)} (${nights} hari)`;
    }
    if (popInEl) popInEl.textContent = formatFullIndo(calStartDate);
    if (popOutEl) popOutEl.textContent = formatFullIndo(calEndDate);
}

function renderDualCalendar() {
    const mount = document.getElementById('tvk-dual-calendar-mount');
    if (!mount) return;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    let html = '';
    for (let offset = 0; offset < 2; offset++) {
        const current = new Date(calBaseYear, calBaseMonth + offset, 1);
        const y = current.getFullYear();
        const m = current.getMonth();
        const monthTitle = `${BULAN_PANJANG[m]} ${y}`;

        // Monday-first index (Sen=0 ... Min=6)
        const firstDayJS = new Date(y, m, 1).getDay();
        const leadingBlanks = (firstDayJS + 6) % 7;
        const daysInMonth = new Date(y, m + 1, 0).getDate();

        html += `<div class="tvk-cal-month">`;
        html += `<div class="tvk-cal-month-head">`;
        html += `<span>${monthTitle}</span>`;
        if (offset === 0) {
            html += `<div style="display:flex; gap:4px;">
                        <button type="button" class="tvk-cal-nav-btn" onclick="shiftCalendarMonth(-1)" aria-label="Bulan Sebelumnya">‹</button>
                        <button type="button" class="tvk-cal-nav-btn" onclick="shiftCalendarMonth(1)" aria-label="Bulan Berikutnya">›</button>
                     </div>`;
        } else {
            html += `<span></span>`;
        }
        html += `</div>`;

        html += `<div class="tvk-cal-weekdays">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                 </div>`;
        html += `<div class="tvk-cal-days">`;

        for (let b = 0; b < leadingBlanks; b++) {
            html += `<span></span>`;
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const cellDate = new Date(y, m, d);
            const iso = toISODate(cellDate);
            const isPast = cellDate < today;
            const isSunday = cellDate.getDay() === 0;

            const tCell = cellDate.getTime();
            const tStart = calStartDate ? calStartDate.getTime() : 0;
            const tEnd = calEndDate ? calEndDate.getTime() : 0;

            let cls = 'tvk-cal-day';
            if (isSunday) cls += ' is-sunday';
            if (tCell === tStart || tCell === tEnd) {
                cls += ' is-selected';
            } else if (tCell > tStart && tCell < tEnd) {
                cls += ' is-in-range';
            }

            html += `<button type="button" class="${cls}" ${isPast ? 'disabled' : ''} onclick="onPickCalendarDay('${iso}')">${d}</button>`;
        }

        html += `</div></div>`;
    }

    mount.innerHTML = html;
}

function shiftCalendarMonth(delta) {
    const next = new Date(calBaseYear, calBaseMonth + delta, 1);
    calBaseYear = next.getFullYear();
    calBaseMonth = next.getMonth();
    renderDualCalendar();
}

function onPickCalendarDay(isoStr) {
    const picked = parseISODate(isoStr);
    if (pickingStep === 'start' || picked <= calStartDate) {
        calStartDate = picked;
        calEndDate = new Date(picked.getFullYear(), picked.getMonth(), picked.getDate() + 1);
        pickingStep = 'end';
    } else {
        calEndDate = picked;
        pickingStep = 'start';
        setTimeout(() => closeAllOmniboxPopovers(), 180);
    }
    syncDatePickerDisplay();
    renderDualCalendar();
}

function updateGuestStepper(field, delta) {
    if (field === 'adult') {
        guestState.adult = Math.max(1, Math.min(20, guestState.adult + delta));
    } else if (field === 'child') {
        guestState.child = Math.max(0, Math.min(10, guestState.child + delta));
    } else if (field === 'unit') {
        guestState.unit = Math.max(1, Math.min(10, guestState.unit + delta));
    }
    syncGuestDisplay();
}

function syncGuestDisplay() {
    const aEl = document.getElementById('step-val-adult');
    const cEl = document.getElementById('step-val-child');
    const uEl = document.getElementById('step-val-unit');
    const lblEl = document.getElementById('guest-picker-label');

    if (aEl) aEl.textContent = guestState.adult;
    if (cEl) cEl.textContent = guestState.child;
    if (uEl) uEl.textContent = guestState.unit;
    if (lblEl) {
        lblEl.textContent = `${guestState.adult} dewasa, ${guestState.child} anak, ${guestState.unit} paket`;
    }
}

function toggleOmniboxPopover(popoverId) {
    const pop = document.getElementById(popoverId);
    if (!pop) return;
    const isHidden = pop.hasAttribute('hidden');
    closeAllOmniboxPopovers();
    if (isHidden) {
        pop.removeAttribute('hidden');
    }
}

function closeAllOmniboxPopovers() {
    for (const p of document.querySelectorAll('.tvk-omnibox-popover')) {
        p.setAttribute('hidden', '');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initTravelokaOmniboxPickers();

    // Sticky header transition when scrolling over hero stage
    const siteHeader = document.getElementById('site-header');
    if (siteHeader && siteHeader.classList.contains('tvk-header-over-hero')) {
        const updateHeaderScroll = () => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 30);
        };
        updateHeaderScroll();
        window.addEventListener('scroll', updateHeaderScroll, { passive: true });
    }

    // Fallback for <dialog closedby="any"> in browsers without native closedBy support
    if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
        const outside = (e, dialog) => {
            const r = dialog.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        };
        for (const dialog of document.querySelectorAll('dialog[closedby="any"]')) {
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => {
                pressedOutside = outside(e, dialog);
            });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && outside(e, dialog)) {
                    dialog.close();
                }
            });
        }
    }

    // Reset dialog.returnValue on close
    for (const dialog of document.querySelectorAll('dialog')) {
        dialog.addEventListener('close', () => {
            dialog.returnValue = '';
        });
    }

    // Close user dropdown & omnibox popovers on outside click
    document.addEventListener('click', (e) => {
        for (const menu of document.querySelectorAll('.tvk-user-menu.open')) {
            if (!menu.contains(e.target)) {
                menu.classList.remove('open');
            }
        }
        if (!e.target.closest('.tvk-popover-anchor')) {
            closeAllOmniboxPopovers();
        }
    });

    // Auto-dismiss flash alerts after 6 seconds
    for (const alertBox of document.querySelectorAll('.tvk-alert')) {
        setTimeout(() => {
            alertBox.style.transition = 'opacity 0.4s ease';
            alertBox.style.opacity = '0';
            setTimeout(() => alertBox.remove(), 400);
        }, 6000);
    }
});

// 3. Toast Notification Helper
function showToast(message) {
    let container = document.getElementById('tvk-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'tvk-toast-container';
        container.className = 'tvk-toast-container';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = 'tvk-toast';
    toast.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}

// 4. Copy to Clipboard
function copyToClipboard(text, label = 'Kode') {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            showToast(`${label} "${text}" berhasil disalin`);
        }).catch(() => fallbackCopy(text, label));
    } else {
        fallbackCopy(text, label);
    }
}

function fallbackCopy(text, label) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    document.body.removeChild(textarea);
    showToast(`${label} "${text}" berhasil disalin`);
}

// 5. Omnibox Tab Switching (modern-web-guidance: tabs)
function switchOmniboxTab(selectedTabId) {
    const tablist = document.querySelector('.tvk-omnibox-tabs');
    if (!tablist) return;

    const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
    const panels = Array.from(document.querySelectorAll('.tvk-omnibox-card [role="tabpanel"]'));

    tabs.forEach((tab) => {
        const isSelected = tab.id === selectedTabId;
        tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        tab.toggleAttribute('focusgroupstart', isSelected);
        if (isSelected && typeof tab.scrollIntoView === 'function') {
            tab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        }
    });

    panels.forEach((panel) => {
        const isMatch = panel.getAttribute('aria-labelledby') === selectedTabId;
        if (isMatch) {
            panel.removeAttribute('hidden');
        } else {
            panel.setAttribute('hidden', '');
        }
    });
}

function selectOmniboxSubpill(btn, category) {
    for (const pill of document.querySelectorAll('.tvk-subpill')) {
        pill.classList.toggle('active', pill === btn);
    }
    filterPaketByCategory(category);
}

function pickOmniboxPackagePill(btn, paketId) {
    for (const pill of document.querySelectorAll('.tvk-subpill')) {
        pill.classList.toggle('active', pill === btn);
    }
    const sel = document.getElementById('quick_paket_id');
    if (sel) {
        sel.value = String(paketId);
    }
}

function syncSubpillFromSelect(val) {
    const pills = document.querySelectorAll('.tvk-subpill');
    const idx = parseInt(val, 10) || 0;
    pills.forEach((pill, i) => {
        pill.classList.toggle('active', i === idx);
    });
}

// 6. Catalog Filtering & Sorting on Homepage
let currentCategoryFilter = 'all';

function filterPaketByCategory(category) {
    currentCategoryFilter = category;
    const chips = document.querySelectorAll('.tvk-chip[data-filter]');
    chips.forEach((chip) => {
        chip.classList.toggle('active', chip.dataset.filter === category);
    });
    applyCatalogFilters();
}

function applyCatalogFilters() {
    const cards = Array.from(document.querySelectorAll('.tvk-paket-card[data-kategori]'));
    if (!cards.length) return;

    const keywordInput = document.getElementById('catalog-search-input');
    const keyword = keywordInput ? keywordInput.value.trim().toLowerCase() : '';
    const sortSelect = document.getElementById('catalog-sort-select');
    const sortMode = sortSelect ? sortSelect.value : 'default';

    let visibleCount = 0;
    cards.forEach((card) => {
        const matchCat = currentCategoryFilter === 'all' || card.dataset.kategori === currentCategoryFilter;
        const textContent = (card.dataset.nama + ' ' + card.dataset.deskripsi).toLowerCase();
        const matchKeyword = !keyword || textContent.includes(keyword);

        if (matchCat && matchKeyword) {
            card.style.display = 'flex';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const grid = document.getElementById('paket-catalog-grid');
    if (grid && sortMode !== 'default') {
        const sorted = [...cards].sort((a, b) => {
            const priceA = parseFloat(a.dataset.harga || '0');
            const priceB = parseFloat(b.dataset.harga || '0');
            const ratingA = parseFloat(a.dataset.rating || '0');
            const ratingB = parseFloat(b.dataset.rating || '0');

            if (sortMode === 'price_asc') return priceA - priceB;
            if (sortMode === 'price_desc') return priceB - priceA;
            if (sortMode === 'rating_desc') return ratingB - ratingA;
            return 0;
        });
        sorted.forEach((c) => grid.appendChild(c));
    }

    const emptyNotice = document.getElementById('catalog-empty-notice');
    if (emptyNotice) {
        emptyNotice.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

// 7. Package Detail Modal (<dialog>)
function openPaketDetailModal(btn) {
    const dialog = document.getElementById('paket-detail-dialog');
    if (!dialog) return;

    const id = btn.dataset.id;
    const nama = btn.dataset.nama;
    const harga = btn.dataset.hargaFormatted;
    const hargaAsli = btn.dataset.hargaAsliFormatted;
    const kapasitas = btn.dataset.kapasitas;
    const kategori = btn.dataset.kategoriLabel;
    const rating = btn.dataset.rating;
    const reviews = btn.dataset.reviews;
    const deskripsi = btn.dataset.deskripsi;
    const img = btn.dataset.img;
    const fasilitas = JSON.parse(btn.dataset.fasilitas || '[]');
    const kuota = btn.dataset.kuota || '10';

    document.getElementById('detail-modal-title').textContent = nama;
    document.getElementById('detail-modal-category').textContent = `${kategori} • Kapasitas ${kapasitas}`;
    document.getElementById('detail-modal-img').src = img;
    document.getElementById('detail-modal-img').alt = nama;
    document.getElementById('detail-modal-desc').textContent = deskripsi;
    document.getElementById('detail-modal-price').textContent = harga;
    document.getElementById('detail-modal-strike').textContent = hargaAsli;
    document.getElementById('detail-modal-rating').textContent = `Rating ${rating}/10 (${reviews} ulasan terverifikasi)`;
    document.getElementById('detail-modal-kuota').textContent = `Tersedia ${kuota} paket hari ini`;

    const listEl = document.getElementById('detail-modal-fasilitas');
    listEl.innerHTML = '';
    fasilitas.forEach((item) => {
        const li = document.createElement('li');
        li.className = 'tvk-rule-item';
        li.innerHTML = `<span class="tvk-rule-check">✓</span><span>${item}</span>`;
        listEl.appendChild(li);
    });

    const bookBtn = document.getElementById('detail-modal-book-link');
    if (bookBtn) {
        bookBtn.href = `user/booking.php?paket_id=${encodeURIComponent(id)}`;
    }

    dialog.showModal();
}

// 8. Image Preview Helper
function previewImage(input, previewId = 'image-preview') {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById(previewId);
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
