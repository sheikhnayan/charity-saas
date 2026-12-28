/**
 * Raise Builder — Modular Modern Components & Global Theme Tokens Engine
 * Components: hero-preset, bento-grid, trust-bar, roi-calculator
 */
(function () {
  'use strict';

  const MODERN_TYPES = [
    'hero-preset',
    'bento-grid',
    'trust-bar',
    'roi-calculator',
    'offering-summary',
    'pricing-table',
    'sticky-cta',
    'testimonials',
    'activity-ticker',
    'pitch-deck',
  ];

  function esc(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  // =========================================================================
  // 1. GLOBAL THEME TOKENS
  // =========================================================================
  window.getPageThemeTokens = function () {
    return {
      primary: document.getElementById('pbTokenPrimary')?.value || '#4F46E5',
      accent: document.getElementById('pbTokenAccent')?.value || '#6366F1',
      surface: document.getElementById('pbTokenSurface')?.value || '#FFFFFF',
      text: document.getElementById('pbTokenText')?.value || '#111827',
      radius: document.getElementById('pbTokenRadius')?.value || '12px',
    };
  };

  window.applyPageThemeTokens = function (tokens) {
    const t = tokens || window.getPageThemeTokens();
    const map = {
      pbTokenPrimary: t.primary,
      pbTokenAccent: t.accent,
      pbTokenSurface: t.surface,
      pbTokenText: t.text,
      pbTokenRadius: t.radius,
    };
    Object.entries(map).forEach(([id, val]) => {
      const el = document.getElementById(id);
      if (el && val) el.value = val;
    });

    const page = document.getElementById('page');
    if (page) {
      page.style.setProperty('--site-primary', t.primary || '#4F46E5');
      page.style.setProperty('--site-accent', t.accent || '#6366F1');
      page.style.setProperty('--site-surface', t.surface || '#FFFFFF');
      page.style.setProperty('--site-text', t.text || '#111827');
      page.style.setProperty('--site-radius', t.radius || '12px');
    }
  };

  // =========================================================================
  // 2. COMPONENT DEFAULTS & CANVAS PREVIEW RENDERERS
  // =========================================================================
  function getDefaults(type) {
    switch (type) {
      case 'hero-preset':
        return {
          badge: 'NOW OPEN FOR INVESTMENT',
          title: 'Build Generational Wealth With High-Growth Ventures',
          subtitle: 'Join thousands of investors backing vetted opportunities with transparent terms and real-time reporting.',
          primaryText: 'Invest Now',
          primaryUrl: '/invest',
          secondaryText: 'View Offering',
          secondaryUrl: '#details',
          layout: 'centered',
          theme: 'midnight',
          imageUrl: '',
          bgColor: '#0B1020',
          textColor: '#F8FAFC',
        };
      case 'bento-grid':
        return {
          heading: 'Why Top Investors Choose Us',
          subheading: 'Everything you need for transparent, institutional-grade participation.',
          theme: 'light',
          cards: [
            { icon: 'fas fa-chart-line', badge: 'GROWTH', title: 'Proven Market Traction', desc: 'Consistent year-over-year expansion backed by audited revenue milestones.', wide: true },
            { icon: 'fas fa-shield-alt', badge: 'SECURITY', title: 'SEC-Compliant Structure', desc: 'Institutional custody, clear investor rights, and automated tax documents.', wide: false },
            { icon: 'fas fa-bolt', badge: 'SPEED', title: '2-Minute Checkout', desc: 'Invest via ACH, wire, or card with instant confirmation and dashboard access.', wide: false },
            { icon: 'fas fa-globe', badge: 'SCALE', title: 'Global Community Access', desc: 'Join an active network of founders, advisors, and repeat backers.', wide: true },
          ],
        };
      case 'trust-bar':
        return {
          label: 'AS FEATURED IN & TRUSTED BY',
          items: 'Forbes, Bloomberg, TechCrunch, Wall Street Journal, Yahoo Finance',
          bgColor: '#F8FAFC',
          textColor: '#475569',
        };
      case 'roi-calculator':
        return {
          title: 'Investment Return Estimator',
          subtitle: 'Adjust the slider to estimate your share count and illustrative future value.',
          sharePrice: 10,
          minAmount: 250,
          maxAmount: 25000,
          defaultAmount: 2500,
          ctaText: 'Invest This Amount',
          ctaUrl: '/invest',
          theme: 'light',
        };
      case 'offering-summary':
        return {
          statusBadge: 'LIVE OFFERING · REG CF',
          title: 'Series A Growth Round',
          subtitle: 'Direct equity participation with quarterly investor updates.',
          raisedAmount: 1845000,
          goalAmount: 2500000,
          minInvestment: 500,
          investorCount: 1420,
          deadlineLabel: '18 Days Left',
          ctaText: 'Invest Now',
          ctaUrl: '/invest',
          theme: 'dark',
        };
      case 'pricing-table':
        return {
          heading: 'Choose Your Participation Tier',
          subheading: 'Transparent perks and benefits designed for every level of support.',
          theme: 'light',
          tiers: [
            { name: 'Supporter', price: '$250', period: 'one-time', badge: '', popular: false, features: 'Digital Certificate\nQuarterly Updates\nCommunity Access', ctaText: 'Select Tier', ctaUrl: '/invest' },
            { name: 'Growth Partner', price: '$1,000', period: 'recommended', badge: 'MOST POPULAR', popular: true, features: 'Everything in Supporter\n5% Bonus Shares\nVIP Founder Q&A\nPriority Support', ctaText: 'Join as Partner', ctaUrl: '/invest' },
            { name: 'Executive', price: '$5,000', period: 'institutional', badge: 'VIP', popular: false, features: 'Everything in Partner\n12% Bonus Shares\n1-on-1 Advisory Call\nEarly Deal Access', ctaText: 'Apply Now', ctaUrl: '/invest' },
          ],
        };
      case 'sticky-cta':
        return {
          badge: 'LIMITED TIME',
          headline: 'Round closing soon — reserve your allocation today.',
          ctaText: 'Invest Now',
          ctaUrl: '/invest',
          position: 'bottom',
          bgColor: '#0B1020',
          textColor: '#F8FAFC',
          dismissible: true,
        };
      case 'testimonials':
        return {
          heading: 'Trusted by Investors & Supporters',
          subheading: 'Hear directly from people who have backed our mission.',
          theme: 'light',
          items: [
            { name: 'Elena Vance', role: 'Angel Investor', quote: 'The clearest offering memo and fastest checkout experience I have seen on any platform.', rating: 5 },
            { name: 'Marcus Chen', role: 'Managing Partner', quote: 'Quarterly updates are transparent, timely, and backed by real operational numbers.', rating: 5 },
            { name: 'Sophia Patel', role: 'Community Donor', quote: 'Knowing exactly how our contribution drives measurable impact made supporting an easy choice.', rating: 5 },
          ],
        };
      case 'activity-ticker':
        return {
          heading: 'Live Participation Activity',
          liveSource: true,
          limit: 6,
          theme: 'dark',
          fallbackItems: 'Alex M. contributed $2,500 · 4m ago\nJordan R. contributed $1,000 · 19m ago\nTaylor K. contributed $5,000 · 42m ago\nMorgan S. contributed $500 · 1h ago',
        };
      case 'pitch-deck':
        return {
          badge: 'INVESTOR DATA ROOM',
          heading: 'Pitch Deck & Key Documents',
          subheading: 'Review the full offering presentation and verified supporting documents.',
          deckUrl: '',
          theme: 'light',
          documents: 'Investor Pitch Deck (PDF) | /documents/pitch-deck.pdf | PDF\nExecutive Summary | /documents/executive-summary.pdf | PDF\nFinancial Projections | /documents/financial-model.xlsx | XLSX\nOffering Memorandum | /documents/offering-memo.pdf | Legal',
        };
      default:
        return {};
    }
  }

  function renderCanvasPreview(content, type, data) {
    content._modernData = Object.assign(getDefaults(type), data || {});
    const d = content._modernData;

    if (type === 'hero-preset') {
      const isDark = d.theme === 'midnight';
      const bg = isDark
        ? 'linear-gradient(135deg, #0B1020 0%, #19213A 55%, #252550 100%)'
        : (d.theme === 'custom' ? d.bgColor : '#F5F7FC');
      const fg = isDark ? '#F8FAFC' : (d.theme === 'custom' ? d.textColor : '#111827');
      const subFg = isDark ? '#CBD5E1' : '#475569';
      const isSplit = d.layout === 'split';

      content.innerHTML = `
        <div style="background: ${bg}; color: ${fg}; border-radius: var(--site-radius, 12px); padding: 56px 32px; text-align: ${isSplit ? 'left' : 'center'};">
          <div style="max-width: 1040px; margin: 0 auto; display: ${isSplit ? 'grid' : 'block'}; grid-template-columns: ${isSplit ? '1.15fr 0.85fr' : '1fr'}; gap: 32px; align-items: center;">
            <div>
              ${d.badge ? `<span style="display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: 0.06em; background: rgba(99,102,241,0.18); color: ${isDark ? '#A5B4FC' : 'var(--site-primary, #4F46E5)'}; margin-bottom: 16px;">${esc(d.badge)}</span>` : ''}
              <h1 style="font-size: clamp(1.9rem, 3.5vw, 3rem); font-weight: 800; line-height: 1.15; margin: 0 0 16px; color: ${fg};">${esc(d.title)}</h1>
              <p style="font-size: 1.05rem; line-height: 1.6; color: ${subFg}; max-width: 640px; margin: ${isSplit ? '0 0 28px' : '0 auto 28px'};">${esc(d.subtitle)}</p>
              <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: ${isSplit ? 'flex-start' : 'center'};">
                ${d.primaryText ? `<span style="display: inline-block; background: var(--site-primary, #4F46E5); color: #fff; padding: 12px 24px; border-radius: 9px; font-weight: 700; font-size: 0.95rem;">${esc(d.primaryText)}</span>` : ''}
                ${d.secondaryText ? `<span style="display: inline-block; background: ${isDark ? 'rgba(255,255,255,0.08)' : '#ffffff'}; color: ${fg}; border: 1px solid ${isDark ? 'rgba(255,255,255,0.2)' : '#CBD5E1'}; padding: 12px 24px; border-radius: 9px; font-weight: 600; font-size: 0.95rem;">${esc(d.secondaryText)}</span>` : ''}
              </div>
            </div>
            ${isSplit ? `
              <div style="border-radius: 14px; overflow: hidden; border: 1px solid rgba(148,163,184,0.2); min-height: 240px; background: rgba(99,102,241,0.12); display: flex; align-items: center; justify-content: center;">
                ${d.imageUrl ? `<img src="${esc(d.imageUrl)}" style="width: 100%; height: 100%; object-fit: cover; display: block;">` : `<div style="padding: 32px; color: ${subFg}; font-size: 0.85rem;"><i class="fas fa-image fa-2x d-block mb-2"></i>Add Hero Image URL in Inspector</div>`}
              </div>` : ''}
          </div>
        </div>`;
      return;
    }

    if (type === 'bento-grid') {
      const dark = d.theme === 'dark';
      const cardBg = dark ? '#11182C' : 'var(--site-surface, #FFFFFF)';
      const cardFg = dark ? '#F1F5F9' : 'var(--site-text, #111827)';
      const cardSub = dark ? '#94A3B8' : '#64748B';
      const border = dark ? 'rgba(148,163,184,0.18)' : '#E2E8F0';
      const cards = Array.isArray(d.cards) ? d.cards : [];

      content.innerHTML = `
        <div style="padding: 36px 24px; border-radius: var(--site-radius, 12px); background: ${dark ? '#0B1020' : '#F5F7FC'};">
          <div style="text-align: center; max-width: 680px; margin: 0 auto 28px;">
            <h2 style="margin: 0 0 8px; font-weight: 800; color: ${cardFg};">${esc(d.heading)}</h2>
            <p style="margin: 0; color: ${cardSub};">${esc(d.subheading)}</p>
          </div>
          <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
            ${cards.map(c => `
              <div style="grid-column: ${c.wide ? 'span 2' : 'span 1'}; background: ${cardBg}; border: 1px solid ${border}; border-radius: var(--site-radius, 12px); padding: 22px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                  <span style="width: 38px; height: 38px; border-radius: 10px; background: rgba(99,102,241,0.14); color: var(--site-primary, #4F46E5); display: inline-flex; align-items: center; justify-content: center;"><i class="${esc(c.icon || 'fas fa-star')}"></i></span>
                  ${c.badge ? `<span style="font-size: 11px; font-weight: 700; letter-spacing: 0.05em; color: var(--site-accent, #6366F1);">${esc(c.badge)}</span>` : ''}
                </div>
                <h4 style="margin: 0 0 8px; font-size: 1.05rem; font-weight: 700; color: ${cardFg};">${esc(c.title)}</h4>
                <p style="margin: 0; font-size: 0.88rem; line-height: 1.55; color: ${cardSub};">${esc(c.desc)}</p>
              </div>
            `).join('')}
          </div>
        </div>`;
      return;
    }

    if (type === 'trust-bar') {
      const items = String(d.items || '').split(',').map(s => s.trim()).filter(Boolean);
      content.innerHTML = `
        <div style="background: ${esc(d.bgColor)}; color: ${esc(d.textColor)}; border-radius: var(--site-radius, 12px); padding: 24px 20px; text-align: center; border: 1px solid rgba(148,163,184,0.2);">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; opacity: 0.75; margin-bottom: 14px;">${esc(d.label)}</div>
          <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 24px 36px;">
            ${items.map(name => `<span style="font-size: 1.05rem; font-weight: 800; letter-spacing: -0.02em; opacity: 0.85;">${esc(name)}</span>`).join('')}
          </div>
        </div>`;
      return;
    }

    if (type === 'roi-calculator') {
      const dark = d.theme === 'dark';
      const bg = dark ? '#0B1020' : 'var(--site-surface, #FFFFFF)';
      const fg = dark ? '#F8FAFC' : 'var(--site-text, #111827)';
      const sub = dark ? '#94A3B8' : '#64748B';
      const amt = Number(d.defaultAmount) || 2500;
      const sp = Number(d.sharePrice) || 10;
      const shares = Math.floor(amt / sp);

      content.innerHTML = `
        <div style="background: ${bg}; color: ${fg}; border: 1px solid ${dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0'}; border-radius: var(--site-radius, 12px); padding: 28px; max-width: 760px; margin: 0 auto;">
          <h3 style="margin: 0 0 6px; font-weight: 800; color: ${fg};">${esc(d.title)}</h3>
          <p style="margin: 0 0 20px; font-size: 0.9rem; color: ${sub};">${esc(d.subtitle)}</p>
          <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: ${sub};">Investment Amount</span>
            <strong style="font-size: 1.65rem; color: var(--site-primary, #4F46E5);">$${amt.toLocaleString()}</strong>
          </div>
          <input type="range" disabled min="${Number(d.minAmount) || 100}" max="${Number(d.maxAmount) || 25000}" value="${amt}" style="width: 100%; accent-color: var(--site-primary, #4F46E5); margin-bottom: 18px;">
          <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 20px;">
            <div style="padding: 12px; border-radius: 10px; background: ${dark ? '#141B31' : '#F8FAFC'}; text-align: center;">
              <div style="font-size: 11px; color: ${sub};">Est. Shares</div>
              <div style="font-weight: 800; font-size: 1.05rem;">${shares.toLocaleString()}</div>
            </div>
            <div style="padding: 12px; border-radius: 10px; background: ${dark ? '#141B31' : '#F8FAFC'}; text-align: center;">
              <div style="font-size: 11px; color: ${sub};">1.5× Scenario</div>
              <div style="font-weight: 800; font-size: 1.05rem;">$${Math.round(amt * 1.5).toLocaleString()}</div>
            </div>
            <div style="padding: 12px; border-radius: 10px; background: ${dark ? '#141B31' : '#F8FAFC'}; text-align: center;">
              <div style="font-size: 11px; color: ${sub};">2× Scenario</div>
              <div style="font-weight: 800; font-size: 1.05rem;">$${Math.round(amt * 2).toLocaleString()}</div>
            </div>
            <div style="padding: 12px; border-radius: 10px; background: ${dark ? '#141B31' : '#F8FAFC'}; text-align: center;">
              <div style="font-size: 11px; color: ${sub};">3× Scenario</div>
              <div style="font-weight: 800; font-size: 1.05rem; color: #059669;">$${Math.round(amt * 3).toLocaleString()}</div>
            </div>
          </div>
          <div style="text-align: center;">
            <span style="display: inline-block; background: var(--site-primary, #4F46E5); color: #fff; padding: 11px 26px; border-radius: 9px; font-weight: 700;">${esc(d.ctaText)}</span>
          </div>
        </div>`;
      return;
    }

    if (type === 'offering-summary') {
      const dark = d.theme === 'dark';
      const bg = dark ? 'linear-gradient(145deg, #0B1020 0%, #19213A 100%)' : 'var(--site-surface, #FFFFFF)';
      const fg = dark ? '#F8FAFC' : 'var(--site-text, #111827)';
      const sub = dark ? '#94A3B8' : '#64748B';
      const tileBg = dark ? 'rgba(255,255,255,0.05)' : '#F8FAFC';
      const raised = Number(d.raisedAmount) || 0;
      const goal = Math.max(1, Number(d.goalAmount) || 1);
      const pct = Math.min(100, Math.round((raised / goal) * 100));

      content.innerHTML = `
        <div style="background: ${bg}; color: ${fg}; border: 1px solid ${dark ? 'rgba(148,163,184,0.22)' : '#E2E8F0'}; border-radius: var(--site-radius, 12px); padding: 28px; max-width: 820px; margin: 0 auto;">
          <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px;">
            ${d.statusBadge ? `<span style="padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: 0.06em; background: rgba(16,185,129,0.16); color: #10B981;">${esc(d.statusBadge)}</span>` : ''}
            ${d.deadlineLabel ? `<span style="font-size: 0.82rem; font-weight: 600; color: ${sub};"><i class="fas fa-clock me-1"></i>${esc(d.deadlineLabel)}</span>` : ''}
          </div>
          <h3 style="margin: 0 0 6px; font-weight: 800; color: ${fg};">${esc(d.title)}</h3>
          <p style="margin: 0 0 20px; font-size: 0.92rem; color: ${sub};">${esc(d.subtitle)}</p>
          <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px;">
            <div>
              <strong style="font-size: 1.8rem; font-weight: 800;">$${raised.toLocaleString()}</strong>
              <span style="font-size: 0.88rem; color: ${sub};"> raised of $${goal.toLocaleString()} goal</span>
            </div>
            <strong style="font-size: 1rem; color: var(--site-accent, #6366F1);">${pct}%</strong>
          </div>
          <div style="height: 10px; border-radius: 999px; background: ${dark ? 'rgba(255,255,255,0.12)' : '#E2E8F0'}; overflow: hidden; margin-bottom: 20px;">
            <div style="width: ${pct}%; height: 100%; background: linear-gradient(90deg, var(--site-primary, #4F46E5), var(--site-accent, #6366F1)); border-radius: 999px;"></div>
          </div>
          <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 22px;">
            <div style="padding: 12px; border-radius: 10px; background: ${tileBg};">
              <div style="font-size: 11px; color: ${sub};">Min. Investment</div>
              <div style="font-weight: 800; font-size: 1.05rem;">$${(Number(d.minInvestment) || 0).toLocaleString()}</div>
            </div>
            <div style="padding: 12px; border-radius: 10px; background: ${tileBg};">
              <div style="font-size: 11px; color: ${sub};">Investors</div>
              <div style="font-weight: 800; font-size: 1.05rem;">${(Number(d.investorCount) || 0).toLocaleString()}</div>
            </div>
            <div style="padding: 12px; border-radius: 10px; background: ${tileBg};">
              <div style="font-size: 11px; color: ${sub};">Status</div>
              <div style="font-weight: 800; font-size: 1.05rem; color: #10B981;">Open</div>
            </div>
          </div>
          <span style="display: block; text-align: center; background: var(--site-primary, #4F46E5); color: #fff; padding: 13px 24px; border-radius: 10px; font-weight: 700;">${esc(d.ctaText)}</span>
        </div>`;
      return;
    }

    if (type === 'pricing-table') {
      const dark = d.theme === 'dark';
      const wrapBg = dark ? '#0B1020' : '#F5F7FC';
      const cardBg = dark ? '#11182C' : 'var(--site-surface, #FFFFFF)';
      const fg = dark ? '#F8FAFC' : 'var(--site-text, #111827)';
      const sub = dark ? '#94A3B8' : '#64748B';
      const border = dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
      const tiers = Array.isArray(d.tiers) ? d.tiers : [];

      content.innerHTML = `
        <div style="background: ${wrapBg}; border-radius: var(--site-radius, 12px); padding: 36px 24px;">
          <div style="text-align: center; max-width: 680px; margin: 0 auto 28px;">
            <h2 style="margin: 0 0 8px; font-weight: 800; color: ${fg};">${esc(d.heading)}</h2>
            <p style="margin: 0; color: ${sub};">${esc(d.subheading)}</p>
          </div>
          <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
            ${tiers.map(t => {
              const feats = String(t.features || '').split('\n').map(s => s.trim()).filter(Boolean);
              const pop = !!t.popular;
              return `
                <div style="background: ${cardBg}; border: ${pop ? '2px solid var(--site-primary, #4F46E5)' : '1px solid ' + border}; border-radius: var(--site-radius, 12px); padding: 24px; display: flex; flex-direction: column;">
                  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-weight: 700; font-size: 1rem; color: ${fg};">${esc(t.name)}</span>
                    ${t.badge ? `<span style="font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 999px; background: rgba(99,102,241,0.16); color: var(--site-primary, #4F46E5);">${esc(t.badge)}</span>` : ''}
                  </div>
                  <div style="margin-bottom: 16px;">
                    <span style="font-size: 1.85rem; font-weight: 800; color: ${fg};">${esc(t.price)}</span>
                    ${t.period ? `<span style="font-size: 0.8rem; color: ${sub};"> / ${esc(t.period)}</span>` : ''}
                  </div>
                  <ul style="list-style: none; padding: 0; margin: 0 0 20px; flex: 1;">
                    ${feats.map(f => `<li style="font-size: 0.86rem; color: ${sub}; margin-bottom: 8px;"><i class="fas fa-check-circle me-2" style="color: #059669;"></i>${esc(f)}</li>`).join('')}
                  </ul>
                  <span style="display: block; text-align: center; padding: 10px 16px; border-radius: 8px; font-weight: 700; font-size: 0.88rem; background: ${pop ? 'var(--site-primary, #4F46E5)' : 'transparent'}; color: ${pop ? '#fff' : fg}; border: 1px solid ${pop ? 'var(--site-primary, #4F46E5)' : border};">${esc(t.ctaText)}</span>
                </div>`;
            }).join('')}
          </div>
        </div>`;
      return;
    }

    if (type === 'sticky-cta') {
      content.innerHTML = `
        <div style="background: ${esc(d.bgColor)}; color: ${esc(d.textColor)}; border-radius: var(--site-radius, 12px); padding: 14px 20px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; border: 1px solid rgba(99,102,241,0.35);">
          <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            ${d.badge ? `<span style="padding: 3px 9px; border-radius: 999px; font-size: 10px; font-weight: 800; background: var(--site-primary, #4F46E5); color: #fff;">${esc(d.badge)}</span>` : ''}
            <span data-pb-field="headline" style="font-weight: 600; font-size: 0.92rem;">${esc(d.headline)}</span>
          </div>
          <div style="display: flex; align-items: center; gap: 10px;">
            <span style="background: var(--site-primary, #4F46E5); color: #fff; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 0.84rem;">${esc(d.ctaText)}</span>
            <span style="font-size: 0.72rem; opacity: 0.7;">(Pinned ${esc(d.position)} on live page)</span>
          </div>
        </div>`;
      return;
    }

    if (type === 'testimonials') {
      const dark = d.theme === 'dark';
      const wrapBg = dark ? '#0B1020' : '#F5F7FC';
      const cardBg = dark ? '#11182C' : 'var(--site-surface, #FFFFFF)';
      const fg = dark ? '#F8FAFC' : 'var(--site-text, #111827)';
      const sub = dark ? '#94A3B8' : '#64748B';
      const border = dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
      const items = Array.isArray(d.items) ? d.items : [];

      content.innerHTML = `
        <div style="background: ${wrapBg}; border-radius: var(--site-radius, 12px); padding: 36px 24px;">
          <div style="text-align: center; max-width: 680px; margin: 0 auto 28px;">
            <h2 data-pb-field="heading" style="margin: 0 0 8px; font-weight: 800; color: ${fg};">${esc(d.heading)}</h2>
            <p data-pb-field="subheading" style="margin: 0; color: ${sub};">${esc(d.subheading)}</p>
          </div>
          <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
            ${items.map(it => {
              const stars = '★'.repeat(Math.max(1, Math.min(5, Number(it.rating) || 5)));
              const initials = String(it.name || 'U').split(' ').map(s => s[0]).join('').slice(0, 2).toUpperCase();
              return `
                <div style="background: ${cardBg}; border: 1px solid ${border}; border-radius: var(--site-radius, 12px); padding: 22px; display: flex; flex-direction: column; justify-content: space-between;">
                  <div>
                    <div style="color: #F59E0B; font-size: 0.9rem; letter-spacing: 2px; margin-bottom: 10px;">${stars}</div>
                    <p style="margin: 0 0 18px; font-size: 0.9rem; line-height: 1.6; color: ${fg};">“${esc(it.quote)}”</p>
                  </div>
                  <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 36px; height: 36px; border-radius: 50%; background: rgba(99,102,241,0.16); color: var(--site-primary, #4F46E5); font-weight: 800; font-size: 0.78rem; display: inline-flex; align-items: center; justify-content: center;">${esc(initials)}</span>
                    <div>
                      <div style="font-weight: 700; font-size: 0.86rem; color: ${fg};">${esc(it.name)}</div>
                      <div style="font-size: 0.74rem; color: ${sub};">${esc(it.role)}</div>
                    </div>
                  </div>
                </div>`;
            }).join('')}
          </div>
        </div>`;
      return;
    }

    if (type === 'activity-ticker') {
      const dark = d.theme === 'dark';
      const bg = dark ? '#0B1020' : 'var(--site-surface, #FFFFFF)';
      const fg = dark ? '#F8FAFC' : 'var(--site-text, #111827)';
      const sub = dark ? '#94A3B8' : '#64748B';
      const pillBg = dark ? '#141B31' : '#F8FAFC';
      const border = dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
      const rows = String(d.fallbackItems || '').split('\n').map(s => s.trim()).filter(Boolean);

      content.innerHTML = `
        <div style="background: ${bg}; color: ${fg}; border: 1px solid ${border}; border-radius: var(--site-radius, 12px); padding: 20px 22px;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 8px;">
              <span style="width: 9px; height: 9px; border-radius: 50%; background: #10B981; display: inline-block;"></span>
              <strong data-pb-field="heading" style="font-size: 0.94rem;">${esc(d.heading)}</strong>
            </div>
            <span style="font-size: 0.72rem; color: ${sub};">${d.liveSource ? 'Live DB + Fallback' : 'Manual Feed'}</span>
          </div>
          <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            ${rows.map(r => `<span style="padding: 8px 13px; border-radius: 999px; background: ${pillBg}; border: 1px solid ${border}; font-size: 0.82rem; font-weight: 500;">${esc(r)}</span>`).join('')}
          </div>
        </div>`;
      return;
    }

    if (type === 'pitch-deck') {
      const dark = d.theme === 'dark';
      const bg = dark ? '#0B1020' : 'var(--site-surface, #FFFFFF)';
      const fg = dark ? '#F8FAFC' : 'var(--site-text, #111827)';
      const sub = dark ? '#94A3B8' : '#64748B';
      const tileBg = dark ? '#141B31' : '#F8FAFC';
      const border = dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
      const docs = String(d.documents || '').split('\n').map(line => {
        const parts = line.split('|').map(p => p.trim());
        return { name: parts[0] || '', url: parts[1] || '#', tag: parts[2] || 'PDF' };
      }).filter(doc => doc.name);

      content.innerHTML = `
        <div style="background: ${bg}; color: ${fg}; border: 1px solid ${border}; border-radius: var(--site-radius, 12px); padding: 28px;">
          <div style="margin-bottom: 18px;">
            ${d.badge ? `<span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 0.06em; background: rgba(99,102,241,0.16); color: var(--site-primary, #4F46E5); margin-bottom: 8px;">${esc(d.badge)}</span>` : ''}
            <h3 data-pb-field="heading" style="margin: 0 0 6px; font-weight: 800; color: ${fg};">${esc(d.heading)}</h3>
            <p data-pb-field="subheading" style="margin: 0; font-size: 0.9rem; color: ${sub};">${esc(d.subheading)}</p>
          </div>
          ${d.deckUrl ? `<div style="margin-bottom: 18px; padding: 14px; border-radius: 10px; background: ${tileBg}; border: 1px dashed ${border}; font-size: 0.82rem; color: ${sub};"><i class="fas fa-file-pdf me-2" style="color: var(--site-primary, #4F46E5);"></i>Embedded Deck URL: <strong>${esc(d.deckUrl)}</strong></div>` : ''}
          <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
            ${docs.map(doc => `
              <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 16px; border-radius: 10px; background: ${tileBg}; border: 1px solid ${border};">
                <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                  <span style="padding: 4px 8px; border-radius: 6px; background: rgba(99,102,241,0.14); color: var(--site-primary, #4F46E5); font-size: 10px; font-weight: 800;">${esc(doc.tag)}</span>
                  <span style="font-weight: 600; font-size: 0.88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${esc(doc.name)}</span>
                </div>
                <i class="fas fa-download" style="color: ${sub}; font-size: 0.85rem;"></i>
              </div>
            `).join('')}
          </div>
        </div>`;
    }
  }

  // =========================================================================
  // 3. INSPECTOR HTML BUILDERS
  // =========================================================================
  function buildInspectorHtml(type, content) {
    const d = Object.assign(getDefaults(type), content._modernData || {});
    content._modernData = d;

    if (type === 'hero-preset') {
      return `
        <div class="form-group"><label>Eyebrow Badge</label><input type="text" value="${esc(d.badge)}" oninput="PBModernComponents.update('badge', this.value)"></div>
        <div class="form-group"><label>Headline</label><input type="text" value="${esc(d.title)}" oninput="PBModernComponents.update('title', this.value)"></div>
        <div class="form-group"><label>Subtitle</label><textarea rows="3" oninput="PBModernComponents.update('subtitle', this.value)">${esc(d.subtitle)}</textarea></div>
        <div class="form-group"><label>Layout Style</label>
          <select onchange="PBModernComponents.update('layout', this.value)">
            <option value="centered" ${d.layout === 'centered' ? 'selected' : ''}>Centered Hero</option>
            <option value="split" ${d.layout === 'split' ? 'selected' : ''}>Split (Text Left + Image Right)</option>
          </select>
        </div>
        <div class="form-group"><label>Theme Preset</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="midnight" ${d.theme === 'midnight' ? 'selected' : ''}>Midnight Navy Gradient</option>
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light Slate</option>
            <option value="custom" ${d.theme === 'custom' ? 'selected' : ''}>Custom Colors</option>
          </select>
        </div>
        <div class="form-group"><label>Hero Image URL (Split Layout)</label><input type="url" value="${esc(d.imageUrl)}" placeholder="https://..." oninput="PBModernComponents.update('imageUrl', this.value)"></div>
        <div class="form-group"><label>Primary CTA Text</label><input type="text" value="${esc(d.primaryText)}" oninput="PBModernComponents.update('primaryText', this.value)"></div>
        <div class="form-group"><label>Primary CTA Link</label><input type="text" value="${esc(d.primaryUrl)}" oninput="PBModernComponents.update('primaryUrl', this.value)"></div>
        <div class="form-group"><label>Secondary CTA Text</label><input type="text" value="${esc(d.secondaryText)}" oninput="PBModernComponents.update('secondaryText', this.value)"></div>
        <div class="form-group"><label>Secondary CTA Link</label><input type="text" value="${esc(d.secondaryUrl)}" oninput="PBModernComponents.update('secondaryUrl', this.value)"></div>
        <div class="form-group"><label>Custom Background Color</label><input type="color" value="${esc(d.bgColor)}" onchange="PBModernComponents.update('bgColor', this.value)"></div>
        <div class="form-group"><label>Custom Text Color</label><input type="color" value="${esc(d.textColor)}" onchange="PBModernComponents.update('textColor', this.value)"></div>
      `;
    }

    if (type === 'bento-grid') {
      const cards = Array.isArray(d.cards) ? d.cards : [];
      return `
        <div class="form-group"><label>Section Heading</label><input type="text" value="${esc(d.heading)}" oninput="PBModernComponents.update('heading', this.value)"></div>
        <div class="form-group"><label>Section Subheading</label><textarea rows="2" oninput="PBModernComponents.update('subheading', this.value)">${esc(d.subheading)}</textarea></div>
        <div class="form-group"><label>Theme Style</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
          </select>
        </div>
        ${cards.map((c, i) => `
          <div class="form-group">
            <label>Card ${i + 1} Title</label>
            <input type="text" value="${esc(c.title)}" oninput="PBModernComponents.updateCard(${i}, 'title', this.value)">
            <label style="margin-top:6px;">Card ${i + 1} Description</label>
            <textarea rows="2" oninput="PBModernComponents.updateCard(${i}, 'desc', this.value)">${esc(c.desc)}</textarea>
            <label style="margin-top:6px;">
              <input type="checkbox" ${c.wide ? 'checked' : ''} onchange="PBModernComponents.updateCard(${i}, 'wide', this.checked)">
              Wide Bento Card (2 cols on Desktop)
            </label>
          </div>
        `).join('')}
      `;
    }

    if (type === 'trust-bar') {
      return `
        <div class="form-group"><label>Eyebrow Label</label><input type="text" value="${esc(d.label)}" oninput="PBModernComponents.update('label', this.value)"></div>
        <div class="form-group"><label>Partner / Press Names (comma-separated)</label><textarea rows="3" oninput="PBModernComponents.update('items', this.value)">${esc(d.items)}</textarea></div>
        <div class="form-group"><label>Background Color</label><input type="color" value="${esc(d.bgColor)}" onchange="PBModernComponents.update('bgColor', this.value)"></div>
        <div class="form-group"><label>Text Color</label><input type="color" value="${esc(d.textColor)}" onchange="PBModernComponents.update('textColor', this.value)"></div>
      `;
    }

    if (type === 'roi-calculator') {
      return `
        <div class="form-group"><label>Title</label><input type="text" value="${esc(d.title)}" oninput="PBModernComponents.update('title', this.value)"></div>
        <div class="form-group"><label>Subtitle</label><textarea rows="2" oninput="PBModernComponents.update('subtitle', this.value)">${esc(d.subtitle)}</textarea></div>
        <div class="form-group"><label>Share Price ($)</label><input type="number" step="0.01" min="0.01" value="${esc(d.sharePrice)}" oninput="PBModernComponents.update('sharePrice', parseFloat(this.value) || 10)"></div>
        <div class="form-group"><label>Minimum Amount ($)</label><input type="number" min="1" value="${esc(d.minAmount)}" oninput="PBModernComponents.update('minAmount', parseFloat(this.value) || 100)"></div>
        <div class="form-group"><label>Maximum Amount ($)</label><input type="number" min="100" value="${esc(d.maxAmount)}" oninput="PBModernComponents.update('maxAmount', parseFloat(this.value) || 25000)"></div>
        <div class="form-group"><label>Default Amount ($)</label><input type="number" min="1" value="${esc(d.defaultAmount)}" oninput="PBModernComponents.update('defaultAmount', parseFloat(this.value) || 2500)"></div>
        <div class="form-group"><label>CTA Button Text</label><input type="text" value="${esc(d.ctaText)}" oninput="PBModernComponents.update('ctaText', this.value)"></div>
        <div class="form-group"><label>CTA Link URL</label><input type="text" value="${esc(d.ctaUrl)}" oninput="PBModernComponents.update('ctaUrl', this.value)"></div>
        <div class="form-group"><label>Card Theme</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
          </select>
        </div>
      `;
    }

    if (type === 'offering-summary') {
      return `
        <div class="form-group"><label>Status Badge</label><input type="text" value="${esc(d.statusBadge)}" oninput="PBModernComponents.update('statusBadge', this.value)"></div>
        <div class="form-group"><label>Offering Title</label><input type="text" value="${esc(d.title)}" oninput="PBModernComponents.update('title', this.value)"></div>
        <div class="form-group"><label>Subtitle</label><textarea rows="2" oninput="PBModernComponents.update('subtitle', this.value)">${esc(d.subtitle)}</textarea></div>
        <div class="form-group"><label>Amount Raised ($)</label><input type="number" min="0" value="${esc(d.raisedAmount)}" oninput="PBModernComponents.update('raisedAmount', parseFloat(this.value) || 0)"></div>
        <div class="form-group"><label>Target Goal ($)</label><input type="number" min="1" value="${esc(d.goalAmount)}" oninput="PBModernComponents.update('goalAmount', parseFloat(this.value) || 1)"></div>
        <div class="form-group"><label>Minimum Investment ($)</label><input type="number" min="1" value="${esc(d.minInvestment)}" oninput="PBModernComponents.update('minInvestment', parseFloat(this.value) || 100)"></div>
        <div class="form-group"><label>Investor Count</label><input type="number" min="0" value="${esc(d.investorCount)}" oninput="PBModernComponents.update('investorCount', parseInt(this.value, 10) || 0)"></div>
        <div class="form-group"><label>Deadline Label</label><input type="text" value="${esc(d.deadlineLabel)}" oninput="PBModernComponents.update('deadlineLabel', this.value)"></div>
        <div class="form-group"><label>CTA Button Text</label><input type="text" value="${esc(d.ctaText)}" oninput="PBModernComponents.update('ctaText', this.value)"></div>
        <div class="form-group"><label>CTA Link URL</label><input type="text" value="${esc(d.ctaUrl)}" oninput="PBModernComponents.update('ctaUrl', this.value)"></div>
        <div class="form-group"><label>Card Theme</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
          </select>
        </div>
      `;
    }

    if (type === 'pricing-table') {
      const tiers = Array.isArray(d.tiers) ? d.tiers : [];
      return `
        <div class="form-group"><label>Section Heading</label><input type="text" value="${esc(d.heading)}" oninput="PBModernComponents.update('heading', this.value)"></div>
        <div class="form-group"><label>Subheading</label><textarea rows="2" oninput="PBModernComponents.update('subheading', this.value)">${esc(d.subheading)}</textarea></div>
        <div class="form-group"><label>Theme Style</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
          </select>
        </div>
        ${tiers.map((t, i) => `
          <div class="form-group">
            <label>Tier ${i + 1} Name</label>
            <input type="text" value="${esc(t.name)}" oninput="PBModernComponents.updateTier(${i}, 'name', this.value)">
            <label style="margin-top:6px;">Tier ${i + 1} Price</label>
            <input type="text" value="${esc(t.price)}" oninput="PBModernComponents.updateTier(${i}, 'price', this.value)">
            <label style="margin-top:6px;">Tier ${i + 1} Features (one per line)</label>
            <textarea rows="3" oninput="PBModernComponents.updateTier(${i}, 'features', this.value)">${esc(t.features)}</textarea>
            <label style="margin-top:6px;">Tier ${i + 1} CTA Text</label>
            <input type="text" value="${esc(t.ctaText)}" oninput="PBModernComponents.updateTier(${i}, 'ctaText', this.value)">
            <label style="margin-top:6px;">Tier ${i + 1} CTA Link</label>
            <input type="text" value="${esc(t.ctaUrl)}" oninput="PBModernComponents.updateTier(${i}, 'ctaUrl', this.value)">
            <label style="margin-top:6px;">
              <input type="checkbox" ${t.popular ? 'checked' : ''} onchange="PBModernComponents.updateTier(${i}, 'popular', this.checked)">
              Highlight as Most Popular
            </label>
          </div>
        `).join('')}
      `;
    }

    if (type === 'sticky-cta') {
      return `
        <div class="form-group"><label>Urgency Badge</label><input type="text" value="${esc(d.badge)}" oninput="PBModernComponents.update('badge', this.value)"></div>
        <div class="form-group"><label>Headline Text</label><input type="text" value="${esc(d.headline)}" oninput="PBModernComponents.update('headline', this.value)"></div>
        <div class="form-group"><label>CTA Button Text</label><input type="text" value="${esc(d.ctaText)}" oninput="PBModernComponents.update('ctaText', this.value)"></div>
        <div class="form-group"><label>CTA Link URL</label><input type="text" value="${esc(d.ctaUrl)}" oninput="PBModernComponents.update('ctaUrl', this.value)"></div>
        <div class="form-group"><label>Pinned Position</label>
          <select onchange="PBModernComponents.update('position', this.value)">
            <option value="bottom" ${d.position === 'bottom' ? 'selected' : ''}>Bottom of Screen</option>
            <option value="top" ${d.position === 'top' ? 'selected' : ''}>Top of Screen</option>
          </select>
        </div>
        <div class="form-group"><label>Background Color</label><input type="color" value="${esc(d.bgColor)}" onchange="PBModernComponents.update('bgColor', this.value)"></div>
        <div class="form-group"><label>Text Color</label><input type="color" value="${esc(d.textColor)}" onchange="PBModernComponents.update('textColor', this.value)"></div>
        <div class="form-group"><label><input type="checkbox" ${d.dismissible ? 'checked' : ''} onchange="PBModernComponents.update('dismissible', this.checked)"> Allow visitors to dismiss bar</label></div>
      `;
    }

    if (type === 'testimonials') {
      const items = Array.isArray(d.items) ? d.items : [];
      return `
        <div class="form-group"><label>Section Heading</label><input type="text" value="${esc(d.heading)}" oninput="PBModernComponents.update('heading', this.value)"></div>
        <div class="form-group"><label>Subheading</label><textarea rows="2" oninput="PBModernComponents.update('subheading', this.value)">${esc(d.subheading)}</textarea></div>
        <div class="form-group"><label>Theme Style</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
          </select>
        </div>
        ${items.map((it, i) => `
          <div class="form-group">
            <label>Testimonial ${i + 1} Author</label>
            <input type="text" value="${esc(it.name)}" oninput="PBModernComponents.updateItem(${i}, 'name', this.value)">
            <label style="margin-top:6px;">Role / Title</label>
            <input type="text" value="${esc(it.role)}" oninput="PBModernComponents.updateItem(${i}, 'role', this.value)">
            <label style="margin-top:6px;">Quote</label>
            <textarea rows="2" oninput="PBModernComponents.updateItem(${i}, 'quote', this.value)">${esc(it.quote)}</textarea>
          </div>
        `).join('')}
      `;
    }

    if (type === 'activity-ticker') {
      return `
        <div class="form-group"><label>Ticker Heading</label><input type="text" value="${esc(d.heading)}" oninput="PBModernComponents.update('heading', this.value)"></div>
        <div class="form-group"><label><input type="checkbox" ${d.liveSource ? 'checked' : ''} onchange="PBModernComponents.update('liveSource', this.checked)"> Pull live recent donations from this website</label></div>
        <div class="form-group"><label>Max Items to Show</label><input type="number" min="2" max="20" value="${esc(d.limit)}" oninput="PBModernComponents.update('limit', parseInt(this.value, 10) || 6)"></div>
        <div class="form-group"><label>Theme Style</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
          </select>
        </div>
        <div class="form-group"><label>Fallback / Manual Entries (one per line)</label><textarea rows="4" oninput="PBModernComponents.update('fallbackItems', this.value)">${esc(d.fallbackItems)}</textarea></div>
      `;
    }

    if (type === 'pitch-deck') {
      return `
        <div class="form-group"><label>Eyebrow Badge</label><input type="text" value="${esc(d.badge)}" oninput="PBModernComponents.update('badge', this.value)"></div>
        <div class="form-group"><label>Heading</label><input type="text" value="${esc(d.heading)}" oninput="PBModernComponents.update('heading', this.value)"></div>
        <div class="form-group"><label>Subheading</label><textarea rows="2" oninput="PBModernComponents.update('subheading', this.value)">${esc(d.subheading)}</textarea></div>
        <div class="form-group"><label>Embedded Deck / PDF URL (Optional)</label><input type="url" value="${esc(d.deckUrl)}" placeholder="https://.../deck.pdf" oninput="PBModernComponents.update('deckUrl', this.value)"></div>
        <div class="form-group"><label>Documents (one per line: Name | URL | Tag)</label><textarea rows="5" oninput="PBModernComponents.update('documents', this.value)">${esc(d.documents)}</textarea></div>
        <div class="form-group"><label>Theme Style</label>
          <select onchange="PBModernComponents.update('theme', this.value)">
            <option value="light" ${d.theme === 'light' ? 'selected' : ''}>Clean Light</option>
            <option value="dark" ${d.theme === 'dark' ? 'selected' : ''}>Midnight Dark</option>
          </select>
        </div>
      `;
    }

    return '';
  }

  window.PBModernComponents = {
    isModern(type) {
      return MODERN_TYPES.includes(type);
    },
    createContent(type, initialData) {
      const div = document.createElement('div');
      div.className = `modern-${type}-preview`;
      renderCanvasPreview(div, type, initialData || getDefaults(type));
      return div;
    },
    buildInspector(type, content) {
      return buildInspectorHtml(type, content);
    },
    update(key, value) {
      const comp = window.selectedComponent;
      if (!comp) return;
      const content = typeof window.getContentElement === 'function' ? window.getContentElement(comp) : comp.querySelector('.component-content');
      if (!content) return;
      const type = comp.dataset.type;
      content._modernData = Object.assign(getDefaults(type), content._modernData || {});
      content._modernData[key] = value;
      renderCanvasPreview(content, type, content._modernData);
    },
    updateCard(index, key, value) {
      const comp = window.selectedComponent;
      if (!comp) return;
      const content = typeof window.getContentElement === 'function' ? window.getContentElement(comp) : comp.querySelector('.component-content');
      if (!content) return;
      const type = comp.dataset.type;
      content._modernData = Object.assign(getDefaults(type), content._modernData || {});
      if (Array.isArray(content._modernData.cards) && content._modernData.cards[index]) {
        content._modernData.cards[index][key] = value;
      }
      renderCanvasPreview(content, type, content._modernData);
    },
    updateTier(index, key, value) {
      const comp = window.selectedComponent;
      if (!comp) return;
      const content = typeof window.getContentElement === 'function' ? window.getContentElement(comp) : comp.querySelector('.component-content');
      if (!content) return;
      const type = comp.dataset.type;
      content._modernData = Object.assign(getDefaults(type), content._modernData || {});
      if (Array.isArray(content._modernData.tiers) && content._modernData.tiers[index]) {
        content._modernData.tiers[index][key] = value;
      }
      renderCanvasPreview(content, type, content._modernData);
    },
    updateItem(index, key, value) {
      const comp = window.selectedComponent;
      if (!comp) return;
      const content = typeof window.getContentElement === 'function' ? window.getContentElement(comp) : comp.querySelector('.component-content');
      if (!content) return;
      const type = comp.dataset.type;
      content._modernData = Object.assign(getDefaults(type), content._modernData || {});
      if (Array.isArray(content._modernData.items) && content._modernData.items[index]) {
        content._modernData.items[index][key] = value;
      }
      renderCanvasPreview(content, type, content._modernData);
    },
    serialize(content) {
      return content && content._modernData ? JSON.parse(JSON.stringify(content._modernData)) : {};
    },
    hydrate(content, type, data) {
      renderCanvasPreview(content, type, data || getDefaults(type));
    },
  };
})();
