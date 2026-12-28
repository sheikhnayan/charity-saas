/**
 * Raise Builder — Pro Studio UX Module
 * Modular enhancements: Duplicate, Cross-Page Copy/Paste, Copy/Paste Style,
 * Move Up/Down, Keyboard Shortcuts (Ctrl+S/Z/D/C/V/Del/Esc), and Local Revision History.
 */
(function () {
  'use strict';

  const CLIPBOARD_KEY = 'rb_pb_clipboard_v1';
  const STYLE_CLIP_KEY = 'rb_pb_style_clipboard_v1';
  const HISTORY_PREFIX = 'rb_pb_history_page_';
  const MAX_REVISIONS = 15;

  function isTypingTarget(el) {
    if (!el) return false;
    const tag = (el.tagName || '').toLowerCase();
    return tag === 'input' || tag === 'textarea' || tag === 'select' || el.isContentEditable || !!el.closest('.ql-editor');
  }

  function toast(title, msg) {
    if (typeof window.showSuccessNotification === 'function') {
      window.showSuccessNotification(title, msg || '', 2600);
      return;
    }
    if (typeof window.showInfoNotification === 'function') {
      window.showInfoNotification(title, msg || '', 2600);
      return;
    }
    console.log('[Studio]', title, msg || '');
  }

  function getSelected() {
    return window.selectedComponent || document.querySelector('#page .component.selected');
  }

  function cloneComponentNode(comp) {
    const clone = comp.cloneNode(true);
    clone.classList.remove('selected');
    const newId = 'component-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
    clone.id = newId;

    // Deep-copy _responsiveStyles JS property from original to clone
    const origContent = comp.querySelector('.component-content') || comp;
    const cloneContent = clone.querySelector('.component-content') || clone;
    if (origContent && origContent._responsiveStyles) {
      cloneContent._responsiveStyles = JSON.parse(JSON.stringify(origContent._responsiveStyles));
    }
    if (comp._responsiveStyles) {
      clone._responsiveStyles = JSON.parse(JSON.stringify(comp._responsiveStyles));
    }

    // Re-bind click selection
    clone.addEventListener('click', function (e) {
      e.stopPropagation();
      if (typeof window.selectComponent === 'function') window.selectComponent(clone);
    });

    return clone;
  }

  function duplicateSelected() {
    const comp = getSelected();
    if (!comp || !comp.parentElement) return;
    const clone = cloneComponentNode(comp);
    comp.parentElement.insertBefore(clone, comp.nextSibling);
    if (typeof window.selectComponent === 'function') window.selectComponent(clone);
    if (typeof window.updatePageStructure === 'function') window.updatePageStructure();
    toast('Duplicated', `Cloned "${comp.dataset.type || 'component'}"`);
  }

  function copySelected() {
    const comp = getSelected();
    if (!comp) return;
    const content = comp.querySelector('.component-content') || comp;
    const payload = {
      type: comp.dataset.type || '',
      html: comp.outerHTML,
      responsiveStyles: content._responsiveStyles || comp._responsiveStyles || null,
    };
    try {
      sessionStorage.setItem(CLIPBOARD_KEY, JSON.stringify(payload));
      toast('Copied', `Copied "${payload.type || 'component'}" — press Ctrl+V to paste`);
    } catch (e) {
      console.warn('Copy failed:', e);
    }
  }

  function pasteComponent() {
    let raw = null;
    try { raw = sessionStorage.getItem(CLIPBOARD_KEY); } catch (e) {}
    if (!raw) return;
    try {
      const payload = JSON.parse(raw);
      const temp = document.createElement('div');
      temp.innerHTML = payload.html;
      const node = temp.firstElementChild;
      if (!node) return;
      node.classList.remove('selected');
      node.id = 'component-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
      const content = node.querySelector('.component-content') || node;
      if (payload.responsiveStyles) {
        content._responsiveStyles = JSON.parse(JSON.stringify(payload.responsiveStyles));
      }
      node.addEventListener('click', function (e) {
        e.stopPropagation();
        if (typeof window.selectComponent === 'function') window.selectComponent(node);
      });

      const current = getSelected();
      const pageEl = document.getElementById('page');
      if (current && current.parentElement) {
        current.parentElement.insertBefore(node, current.nextSibling);
      } else if (pageEl) {
        const dz = pageEl.querySelector('.dropzone');
        if (dz) dz.remove();
        pageEl.appendChild(node);
      }
      if (typeof window.selectComponent === 'function') window.selectComponent(node);
      if (typeof window.updatePageStructure === 'function') window.updatePageStructure();
      toast('Pasted', `Inserted "${payload.type || 'component'}"`);
    } catch (e) {
      console.warn('Paste failed:', e);
    }
  }

  function copyStyle() {
    const comp = getSelected();
    if (!comp) return;
    const content = comp.querySelector('.component-content') || comp;
    const payload = {
      responsiveStyles: content._responsiveStyles || comp._responsiveStyles || null,
      backgroundColor: content.style.backgroundColor || comp.style.backgroundColor || '',
      color: content.style.color || comp.style.color || '',
      textAlign: content.style.textAlign || comp.style.textAlign || '',
    };
    try {
      sessionStorage.setItem(STYLE_CLIP_KEY, JSON.stringify(payload));
      toast('Style Copied', 'Select another element and click Paste Style');
    } catch (e) {}
  }

  function pasteStyle() {
    const comp = getSelected();
    if (!comp) return;
    let raw = null;
    try { raw = sessionStorage.getItem(STYLE_CLIP_KEY); } catch (e) {}
    if (!raw) return;
    try {
      const s = JSON.parse(raw);
      const content = comp.querySelector('.component-content') || comp;
      if (s.responsiveStyles) {
        content._responsiveStyles = JSON.parse(JSON.stringify(s.responsiveStyles));
        if (typeof window.applyResponsiveStylesToElement === 'function') {
          window.applyResponsiveStylesToElement(content);
        }
      }
      if (s.backgroundColor) content.style.backgroundColor = s.backgroundColor;
      if (s.color) content.style.color = s.color;
      if (s.textAlign) content.style.textAlign = s.textAlign;
      if (typeof window.updatePropertyPanel === 'function') window.updatePropertyPanel();
      toast('Style Pasted', 'Applied spacing, borders, and colors');
    } catch (e) {}
  }

  function moveSelected(dir) {
    const comp = getSelected();
    if (!comp || !comp.parentElement) return;
    if (dir === -1 && comp.previousElementSibling && comp.previousElementSibling.classList.contains('component')) {
      comp.parentElement.insertBefore(comp, comp.previousElementSibling);
      if (typeof window.updatePageStructure === 'function') window.updatePageStructure();
    } else if (dir === 1 && comp.nextElementSibling && comp.nextElementSibling.classList.contains('component')) {
      comp.parentElement.insertBefore(comp.nextElementSibling, comp);
      if (typeof window.updatePageStructure === 'function') window.updatePageStructure();
    }
  }

  // Local Revision History
  function getHistoryKey() {
    const pageId = document.getElementById('page_id')?.value || 'default';
    return HISTORY_PREFIX + pageId;
  }

  function readHistory() {
    try {
      return JSON.parse(localStorage.getItem(getHistoryKey()) || '[]');
    } catch (e) {
      return [];
    }
  }

  function recordRevisionSnapshot() {
    if (typeof window.serializeBuilder !== 'function') return;
    try {
      const state = window.serializeBuilder();
      const list = readHistory();
      list.unshift({
        id: Date.now(),
        savedAt: new Date().toLocaleString(),
        componentCount: Array.isArray(state?.components) ? state.components.length : 0,
        state: state,
      });
      localStorage.setItem(getHistoryKey(), JSON.stringify(list.slice(0, MAX_REVISIONS)));
    } catch (e) {
      console.warn('Could not save local revision snapshot:', e);
    }
  }

  function showModalSafe(modal) {
    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(modal).show();
    } else {
      modal.classList.add('show');
      modal.style.display = 'block';
    }
  }

  function hideModalSafe(modal) {
    if (window.bootstrap && window.bootstrap.Modal) {
      const inst = window.bootstrap.Modal.getInstance(modal);
      if (inst) inst.hide();
    } else {
      modal.classList.remove('show');
      modal.style.display = 'none';
    }
  }

  function applyRestoredState(state, modal) {
    if (typeof window.hydrateBuilderState === 'function') {
      window.hydrateBuilderState(state);
    } else if (typeof window.loadBuilderFromState === 'function') {
      window.loadBuilderFromState(state);
    } else if (typeof window.deserializeBuilder === 'function') {
      window.deserializeBuilder(state);
    } else {
      window.__restoredRevision = state;
    }
    hideModalSafe(modal);
    toast('Revision Restored', 'Review the canvas and click Publish or Save Draft to persist');
  }

  function openHistoryModal() {
    const pageId = document.getElementById('page_id')?.value;
    let modal = document.getElementById('pbHistoryModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'pbHistoryModal';
      modal.className = 'modal fade';
      modal.tabIndex = -1;
      modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><i class="bi bi-clock-history me-2"></i>Revision History</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="pbHistoryBody" style="max-height: 400px; overflow-y: auto;"></div>
            <div class="modal-footer">
              <small class="text-muted me-auto" id="pbHistoryFooterNote">Server & local snapshots</small>
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>`;
      document.body.appendChild(modal);
    }

    const body = document.getElementById('pbHistoryBody');
    const footerNote = document.getElementById('pbHistoryFooterNote');
    body.innerHTML = '<div class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin me-2"></i>Loading revisions...</div>';
    showModalSafe(modal);

    function renderLocalFallback() {
      const list = readHistory();
      if (footerNote) footerNote.textContent = `Last ${MAX_REVISIONS} local browser snapshots`;
      if (!list.length) {
        body.innerHTML = '<div class="text-center text-muted py-4">No revisions yet. Click <strong>Publish</strong> or <strong>Save Draft</strong> to record your first snapshot.</div>';
        return;
      }
      body.innerHTML = list.map((rev, idx) => `
        <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded" style="border: 1px solid var(--pb-panel-border); background: var(--pb-panel-surface);">
          <div>
            <div class="fw-semibold" style="font-size: 0.82rem; color: var(--pb-panel-text);">${idx === 0 ? 'Latest Save' : 'Revision #' + (list.length - idx)}</div>
            <small class="text-muted">${rev.savedAt} · ${rev.componentCount} component(s)</small>
          </div>
          <button type="button" class="btn btn-sm btn-primary" data-pb-restore="${rev.id}">Restore</button>
        </div>
      `).join('');

      body.querySelectorAll('[data-pb-restore]').forEach(btn => {
        btn.addEventListener('click', function () {
          const id = Number(this.getAttribute('data-pb-restore'));
          const target = list.find(r => r.id === id);
          if (!target || !confirm('Restore this revision into the canvas?')) return;
          applyRestoredState(target.state, modal);
        });
      });
    }

    if (!pageId) {
      renderLocalFallback();
      return;
    }

    fetch(`/admins/page/revisions/${encodeURIComponent(pageId)}`)
      .then(r => (r.ok ? r.json() : Promise.reject()))
      .then(data => {
        const serverRevs = Array.isArray(data?.revisions) ? data.revisions : [];
        if (!serverRevs.length) {
          renderLocalFallback();
          return;
        }
        if (footerNote) footerNote.textContent = `${serverRevs.length} server revision(s) stored in database`;
        body.innerHTML = serverRevs.map(rev => `
          <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded" style="border: 1px solid var(--pb-panel-border); background: var(--pb-panel-surface);">
            <div>
              <div class="fw-semibold" style="font-size: 0.82rem; color: var(--pb-panel-text);">
                <span class="pb-audit-pill ${rev.is_published ? 'pass' : 'warn'}">${rev.is_published ? 'Published' : 'Draft'}</span>
                ${rev.label || 'Revision'}
              </div>
              <small class="text-muted">${rev.created_at} · ${rev.author} · ${rev.component_count} component(s)</small>
            </div>
            <button type="button" class="btn btn-sm btn-primary" data-pb-server-restore="${rev.id}">Restore</button>
          </div>
        `).join('');

        body.querySelectorAll('[data-pb-server-restore]').forEach(btn => {
          btn.addEventListener('click', function () {
            const revId = this.getAttribute('data-pb-server-restore');
            if (!confirm('Restore this server revision into the canvas?')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            fetch(`/admins/page/revisions/${encodeURIComponent(pageId)}/restore/${encodeURIComponent(revId)}`, {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            })
              .then(r => r.json())
              .then(res => {
                if (res && res.success && res.state) {
                  applyRestoredState(res.state, modal);
                }
              })
              .catch(() => toast('Restore Failed', 'Could not load revision from server'));
          });
        });
      })
      .catch(renderLocalFallback);
  }

  function injectQuickActionBar() {
    const header = document.querySelector('.pb-inspector-header');
    if (!header || document.getElementById('pbQuickActions')) return;

    const bar = document.createElement('div');
    bar.id = 'pbQuickActions';
    bar.className = 'pb-quick-actions';
    bar.innerHTML = `
      <button type="button" class="pb-qa-btn" data-act="up" title="Move Up"><i class="bi bi-arrow-up"></i></button>
      <button type="button" class="pb-qa-btn" data-act="down" title="Move Down"><i class="bi bi-arrow-down"></i></button>
      <button type="button" class="pb-qa-btn" data-act="dup" title="Duplicate (Ctrl+D)"><i class="bi bi-copy"></i></button>
      <button type="button" class="pb-qa-btn" data-act="copy" title="Copy Element (Ctrl+C)"><i class="bi bi-clipboard"></i></button>
      <button type="button" class="pb-qa-btn" data-act="paste" title="Paste Element (Ctrl+V)"><i class="bi bi-clipboard-check"></i></button>
      <button type="button" class="pb-qa-btn" data-act="copyStyle" title="Copy Style"><i class="bi bi-eyedropper"></i></button>
      <button type="button" class="pb-qa-btn" data-act="pasteStyle" title="Paste Style"><i class="bi bi-brush"></i></button>
    `;
    header.insertAdjacentElement('afterend', bar);

    bar.addEventListener('click', function (e) {
      const btn = e.target.closest('.pb-qa-btn');
      if (!btn) return;
      const act = btn.dataset.act;
      if (act === 'up') moveSelected(-1);
      else if (act === 'down') moveSelected(1);
      else if (act === 'dup') duplicateSelected();
      else if (act === 'copy') copySelected();
      else if (act === 'paste') pasteComponent();
      else if (act === 'copyStyle') copyStyle();
      else if (act === 'pasteStyle') pasteStyle();
    });
  }

  function wrapSaveForHistory() {
    if (typeof window.saveBuilderState === 'function' && !window.saveBuilderState._pbWrapped) {
      const orig = window.saveBuilderState;
      window.saveBuilderState = function () {
        recordRevisionSnapshot();
        return orig.apply(this, arguments);
      };
      window.saveBuilderState._pbWrapped = true;
    }
  }

  function bindKeyboardShortcuts() {
    document.addEventListener('keydown', function (e) {
      const mod = e.ctrlKey || e.metaKey;
      if (mod && e.key.toLowerCase() === 's') {
        e.preventDefault();
        if (typeof window.saveBuilderState === 'function') window.saveBuilderState();
        return;
      }

      if (isTypingTarget(e.target)) return;

      if (mod && e.key.toLowerCase() === 'z' && !e.shiftKey) {
        e.preventDefault();
        if (typeof window.undoLastAction === 'function') window.undoLastAction();
      } else if ((mod && e.shiftKey && e.key.toLowerCase() === 'z') || (mod && e.key.toLowerCase() === 'y')) {
        e.preventDefault();
        if (typeof window.redoLastAction === 'function') window.redoLastAction();
      } else if (mod && e.key.toLowerCase() === 'd') {
        e.preventDefault();
        duplicateSelected();
      } else if (mod && e.key.toLowerCase() === 'c') {
        if (!window.getSelection().toString()) {
          e.preventDefault();
          copySelected();
        }
      } else if (mod && e.key.toLowerCase() === 'v') {
        e.preventDefault();
        pasteComponent();
      } else if (e.key === 'Escape') {
        const comp = getSelected();
        if (comp) comp.classList.remove('selected');
        window.selectedComponent = null;
      }
    });
  }

  // =========================================================================
  // PRE-PUBLISH SEO, ACCESSIBILITY & PERFORMANCE HEALTH CHECKER
  // =========================================================================
  function runHealthAudit() {
    const page = document.getElementById('page');
    const checks = [];
    if (!page) return { score: 0, checks };

    const components = Array.from(page.querySelectorAll('.component'));
    if (components.length === 0) {
      checks.push({
        level: 'fail',
        title: 'Empty Page Canvas',
        detail: 'Add at least one component before publishing your page.',
        target: null,
      });
      return { score: 20, checks };
    }

    // 1. Heading H1 check
    const h1s = Array.from(page.querySelectorAll('h1'));
    if (h1s.length === 0) {
      checks.push({
        level: 'warn',
        title: 'Missing Primary H1 Heading',
        detail: 'Add a Hero Banner or H1 heading for strong SEO hierarchy.',
        target: components[0],
      });
    } else if (h1s.length > 1) {
      checks.push({
        level: 'warn',
        title: `Multiple H1 Headings (${h1s.length})`,
        detail: 'Best practice is to have one primary H1 per page and use H2/H3 for sub-sections.',
        target: h1s[1].closest('.component'),
      });
    } else {
      checks.push({
        level: 'pass',
        title: 'SEO Heading Hierarchy',
        detail: 'Page has a single primary H1 heading.',
        target: null,
      });
    }

    // 2. Image Alt Text check
    const imgs = Array.from(page.querySelectorAll('img'));
    const missingAlt = imgs.filter(img => !(img.getAttribute('alt') || '').trim());
    if (missingAlt.length > 0) {
      checks.push({
        level: 'warn',
        title: `${missingAlt.length} Image(s) Missing Alt Text`,
        detail: 'Add descriptive alt text to improve accessibility and search indexing.',
        target: missingAlt[0].closest('.component'),
      });
    } else if (imgs.length > 0) {
      checks.push({
        level: 'pass',
        title: 'Image Accessibility',
        detail: `All ${imgs.length} image(s) include alt attributes.`,
        target: null,
      });
    }

    // 3. Placeholder / Empty Links check
    const links = Array.from(page.querySelectorAll('a[href]'));
    const deadLinks = links.filter(a => {
      const h = (a.getAttribute('href') || '').trim();
      return !h || h === '#';
    });
    if (deadLinks.length > 0) {
      checks.push({
        level: 'warn',
        title: `${deadLinks.length} Placeholder Link(s) Found`,
        detail: 'Replace "#" links with real destination URLs before publishing.',
        target: deadLinks[0].closest('.component'),
      });
    } else {
      checks.push({
        level: 'pass',
        title: 'Link Integrity',
        detail: links.length ? `All ${links.length} link(s) point to valid destinations.` : 'No broken placeholder links detected.',
        target: null,
      });
    }

    // 4. Conversion CTA check
    const hasCta = page.querySelector('a, button, [data-type="hero-preset"], [data-type="invest-cta"], [data-type="offering-summary"], [data-type="sticky-cta"], [data-type="donation-form"]');
    if (!hasCta) {
      checks.push({
        level: 'warn',
        title: 'No Call-to-Action Detected',
        detail: 'Consider adding a Hero Banner, Offering Summary, or Sticky CTA bar to drive conversions.',
        target: null,
      });
    } else {
      checks.push({
        level: 'pass',
        title: 'Conversion Call-to-Action Present',
        detail: 'Page contains interactive action elements for visitors.',
        target: null,
      });
    }

    // 5. Page Complexity / Performance check
    if (components.length > 30) {
      checks.push({
        level: 'warn',
        title: `Heavy Page (${components.length} Components)`,
        detail: 'Consider consolidating sections to keep mobile load times crisp.',
        target: null,
      });
    } else {
      checks.push({
        level: 'pass',
        title: 'Optimal Page Weight',
        detail: `${components.length} component(s) on canvas — great for fast rendering.`,
        target: null,
      });
    }

    let score = 100;
    checks.forEach(c => {
      if (c.level === 'fail') score -= 30;
      else if (c.level === 'warn') score -= 12;
    });
    score = Math.max(0, Math.min(100, score));
    return { score, checks };
  }

  function openHealthModal() {
    const { score, checks } = runHealthAudit();
    let modal = document.getElementById('pbAuditModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'pbAuditModal';
      modal.className = 'modal fade';
      modal.tabIndex = -1;
      modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><i class="bi bi-shield-check me-2"></i>Pre-Publish Health Check</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="pbAuditBody" style="max-height: 460px; overflow-y: auto;"></div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-primary btn-sm me-auto" id="pbAuditRerunBtn"><i class="bi bi-arrow-clockwise me-1"></i>Re-scan Page</button>
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>`;
      document.body.appendChild(modal);
      document.getElementById('pbAuditRerunBtn')?.addEventListener('click', openHealthModal);
    }

    const color = score >= 85 ? '#059669' : (score >= 60 ? '#D97706' : '#DC2626');
    const summaryLabel = score >= 85 ? 'Ready to Publish' : (score >= 60 ? 'Minor Improvements Suggested' : 'Action Required');
    const passCount = checks.filter(c => c.level === 'pass').length;
    const warnCount = checks.filter(c => c.level === 'warn').length;
    const failCount = checks.filter(c => c.level === 'fail').length;

    const body = document.getElementById('pbAuditBody');
    body.innerHTML = `
      <div class="pb-audit-score-wrap">
        <div class="pb-audit-ring" style="color: ${color};">${score}</div>
        <div>
          <div style="font-weight: 800; font-size: 1rem; color: var(--pb-panel-text);">${summaryLabel}</div>
          <div style="font-size: 0.78rem; color: var(--pb-panel-muted); margin-top: 2px;">
            ${passCount} passed · ${warnCount} warning(s) · ${failCount} error(s)
          </div>
        </div>
      </div>
      <div id="pbAuditList"></div>
    `;

    const listEl = document.getElementById('pbAuditList');
    checks.forEach((item, idx) => {
      const row = document.createElement('div');
      row.className = 'pb-audit-item';
      const label = item.level === 'pass' ? 'Pass' : (item.level === 'warn' ? 'Warning' : 'Error');
      row.innerHTML = `
        <div>
          <div style="font-size: 0.84rem; font-weight: 700; color: var(--pb-panel-text); margin-bottom: 2px;">
            <span class="pb-audit-pill ${item.level}">${label}</span>${item.title}
          </div>
          <div style="font-size: 0.76rem; color: var(--pb-panel-muted);">${item.detail}</div>
        </div>
        ${item.target ? `<button type="button" class="btn btn-sm btn-outline-primary flex-shrink-0" data-audit-jump="${idx}">Locate</button>` : ''}
      `;
      if (item.target) {
        row.querySelector('[data-audit-jump]')?.addEventListener('click', function () {
          hideModalSafe(modal);
          if (typeof window.selectComponent === 'function') window.selectComponent(item.target);
          item.target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
      }
      listEl.appendChild(row);
    });

    showModalSafe(modal);
  }

  // =========================================================================
  // VISUAL BOX-MODEL SPACING INSPECTOR (TWO-WAY SYNC WITH MARGIN/PADDING)
  // =========================================================================
  function findSpacingInputs(panel, kind) {
    const groups = Array.from(panel.querySelectorAll('.responsive-spacing-group'));
    const group = groups.find(g => (g.querySelector('.spacing-header')?.textContent || '').toLowerCase().includes(kind));
    if (!group) return null;
    const activeTab = group.querySelector('.device-tab.active');
    const device = activeTab?.dataset?.device || 'desktop';
    const activeBlock = group.querySelector(`.device-spacing-controls[data-device="${device}"]`) || group.querySelector('.device-spacing-controls');
    if (!activeBlock) return null;
    const inputs = Array.from(activeBlock.querySelectorAll('input'));
    const map = {};
    inputs.forEach(inp => {
      const lbl = (inp.closest('.spacing-item')?.querySelector('label')?.textContent || '').trim().toLowerCase();
      if (lbl.includes('top')) map.top = inp;
      else if (lbl.includes('right')) map.right = inp;
      else if (lbl.includes('bottom')) map.bottom = inp;
      else if (lbl.includes('left')) map.left = inp;
    });
    return { group, device, map };
  }

  function injectVisualBoxModel() {
    const panel = document.getElementById('property-panel-content');
    if (!panel || panel.querySelector('.pb-box-model-card')) return;
    const marginInfo = findSpacingInputs(panel, 'margin');
    const paddingInfo = findSpacingInputs(panel, 'padding');
    if (!marginInfo && !paddingInfo) return;

    const firstGroup = (marginInfo || paddingInfo).group;
    const card = document.createElement('div');
    card.className = 'pb-box-model-card';
    card.dataset.pbTabTarget = 'design';
    card.innerHTML = `
      <div class="pb-box-model-head">
        <span><i class="bi bi-bounding-box me-1"></i>Box Model</span>
        <span class="pb-box-model-badge" id="pbBmDeviceBadge">${(marginInfo || paddingInfo).device}</span>
      </div>
      <div class="pb-bm-margin">
        <span class="pb-bm-tag">Margin</span>
        <input class="pb-bm-in" data-kind="margin" data-side="top" placeholder="0" title="Margin Top">
        <input class="pb-bm-in" data-kind="margin" data-side="right" placeholder="0" title="Margin Right">
        <input class="pb-bm-in" data-kind="margin" data-side="bottom" placeholder="0" title="Margin Bottom">
        <input class="pb-bm-in" data-kind="margin" data-side="left" placeholder="0" title="Margin Left">
        <div class="pb-bm-padding">
          <span class="pb-bm-tag">Padding</span>
          <input class="pb-bm-in" data-kind="padding" data-side="top" placeholder="0" title="Padding Top">
          <input class="pb-bm-in" data-kind="padding" data-side="right" placeholder="0" title="Padding Right">
          <input class="pb-bm-in" data-kind="padding" data-side="bottom" placeholder="0" title="Padding Bottom">
          <input class="pb-bm-in" data-kind="padding" data-side="left" placeholder="0" title="Padding Left">
          <div class="pb-bm-core">Content</div>
        </div>
      </div>
    `;

    firstGroup.parentElement.insertBefore(card, firstGroup);

    function syncFromInputs() {
      const m = findSpacingInputs(panel, 'margin');
      const p = findSpacingInputs(panel, 'padding');
      const badge = card.querySelector('#pbBmDeviceBadge');
      if (badge) badge.textContent = (m || p)?.device || 'desktop';
      card.querySelectorAll('.pb-bm-in').forEach(bmInp => {
        const src = bmInp.dataset.kind === 'margin' ? m?.map?.[bmInp.dataset.side] : p?.map?.[bmInp.dataset.side];
        bmInp.value = src ? (src.value || '') : '';
      });
    }

    card.querySelectorAll('.pb-bm-in').forEach(bmInp => {
      bmInp.addEventListener('input', function () {
        const info = findSpacingInputs(panel, bmInp.dataset.kind);
        const target = info?.map?.[bmInp.dataset.side];
        if (!target) return;
        target.value = bmInp.value;
        target.dispatchEvent(new Event('input', { bubbles: true }));
      });
    });

    panel.addEventListener('click', function (e) {
      if (e.target.closest('.device-tab')) {
        setTimeout(syncFromInputs, 30);
      }
    });

    syncFromInputs();
  }

  function observeInspectorForBoxModel() {
    const panel = document.getElementById('property-panel-content');
    if (!panel) return;
    let raf = null;
    const obs = new MutationObserver(function () {
      if (raf) cancelAnimationFrame(raf);
      raf = requestAnimationFrame(injectVisualBoxModel);
    });
    obs.observe(panel, { childList: true, subtree: false });
    injectVisualBoxModel();
  }

  // =========================================================================
  // INLINE CANVAS DOUBLE-CLICK TEXT EDITING
  // =========================================================================
  function bindInlineCanvasEditing() {
    const page = document.getElementById('page');
    if (!page) return;

    page.addEventListener('dblclick', function (e) {
      if (e.target.closest('.ql-editor, input, textarea, select, button, .component-actions')) return;
      const comp = e.target.closest('.component');
      if (!comp) return;
      const target = e.target.closest('[data-pb-field], h1, h2, h3, h4, h5, p');
      if (!target || !comp.contains(target)) return;

      e.stopPropagation();
      if (typeof window.selectComponent === 'function') window.selectComponent(comp);

      const prevOutline = target.style.outline;
      const prevOffset = target.style.outlineOffset;
      target.setAttribute('contenteditable', 'true');
      target.style.outline = '2px solid #6366F1';
      target.style.outlineOffset = '3px';
      target.focus();

      // Place caret at end
      try {
        const range = document.createRange();
        range.selectNodeContents(target);
        range.collapse(false);
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(range);
      } catch (err) {}

      function commit() {
        target.removeAttribute('contenteditable');
        target.style.outline = prevOutline;
        target.style.outlineOffset = prevOffset;
        target.removeEventListener('blur', commit);
        target.removeEventListener('keydown', onKey);

        const field = target.getAttribute('data-pb-field');
        if (field) {
          const content = typeof window.getContentElement === 'function'
            ? window.getContentElement(comp)
            : comp.querySelector('.component-content');
          if (content && content._modernData) {
            content._modernData[field] = target.textContent.trim();
            if (typeof window.updatePropertyPanel === 'function') {
              window.updatePropertyPanel();
            }
          }
        }
      }

      function onKey(ev) {
        if (ev.key === 'Escape') {
          ev.preventDefault();
          target.blur();
        } else if (ev.key === 'Enter' && /^(H[1-5]|SPAN)$/.test(target.tagName)) {
          ev.preventDefault();
          target.blur();
        }
      }

      target.addEventListener('blur', commit);
      target.addEventListener('keydown', onKey);
    });
  }

  function boot() {
    injectQuickActionBar();
    wrapSaveForHistory();
    bindKeyboardShortcuts();
    observeInspectorForBoxModel();
    bindInlineCanvasEditing();

    const histBtn = document.getElementById('pbHistoryBtn');
    if (histBtn) histBtn.addEventListener('click', openHistoryModal);

    const auditBtn = document.getElementById('pbAuditBtn');
    if (auditBtn) auditBtn.addEventListener('click', openHealthModal);
  }

  window.PBStudioPro = { runHealthAudit, openHealthModal };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
