@php
    $type = $type ?? ($componentType ?? ($component['type'] ?? ''));
    $md = $component['modernData'] ?? [];
@endphp

@if($type === 'hero-preset')
    @php
        $badge = $md['badge'] ?? 'NOW OPEN FOR INVESTMENT';
        $title = $md['title'] ?? 'Build Generational Wealth With High-Growth Ventures';
        $subtitle = $md['subtitle'] ?? '';
        $primaryText = $md['primaryText'] ?? 'Invest Now';
        $primaryUrl = $md['primaryUrl'] ?? '/invest';
        $secondaryText = $md['secondaryText'] ?? '';
        $secondaryUrl = $md['secondaryUrl'] ?? '#details';
        $layout = $md['layout'] ?? 'centered';
        $theme = $md['theme'] ?? 'midnight';
        $imageUrl = $md['imageUrl'] ?? '';
        $bgColor = $md['bgColor'] ?? '#0B1020';
        $textColor = $md['textColor'] ?? '#F8FAFC';

        $isDark = ($theme === 'midnight');
        $bg = $isDark
            ? 'linear-gradient(135deg, #0B1020 0%, #19213A 55%, #252550 100%)'
            : ($theme === 'custom' ? $bgColor : '#F5F7FC');
        $fg = $isDark ? '#F8FAFC' : ($theme === 'custom' ? $textColor : 'var(--site-text, #111827)');
        $subFg = $isDark ? '#CBD5E1' : '#475569';
        $isSplit = ($layout === 'split');
    @endphp
    <section class="rb-mod-hero" style="background: {{ $bg }}; color: {{ $fg }}; border-radius: var(--site-radius, 12px); padding: clamp(40px, 6vw, 76px) clamp(20px, 4vw, 48px); {{ $styleStr }}">
        <div class="rb-mod-hero-inner {{ $isSplit ? 'is-split' : '' }}" style="max-width: 1120px; margin: 0 auto; text-align: {{ $isSplit ? 'left' : 'center' }};">
            <div>
                @if(!empty($badge))
                    <span style="display: inline-block; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: 0.06em; background: rgba(99,102,241,0.18); color: {{ $isDark ? '#A5B4FC' : 'var(--site-primary, #4F46E5)' }}; margin-bottom: 18px;">
                        {{ $badge }}
                    </span>
                @endif
                <h1 style="font-size: clamp(2rem, 4vw, 3.25rem); font-weight: 800; line-height: 1.14; margin: 0 0 18px; color: {{ $fg }};">
                    {{ $title }}
                </h1>
                @if(!empty($subtitle))
                    <p style="font-size: 1.08rem; line-height: 1.65; color: {{ $subFg }}; max-width: 660px; margin: {{ $isSplit ? '0 0 28px' : '0 auto 28px' }};">
                        {{ $subtitle }}
                    </p>
                @endif
                <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: {{ $isSplit ? 'flex-start' : 'center' }};">
                    @if(!empty($primaryText))
                        <a href="{{ $primaryUrl }}" style="display: inline-block; background: var(--site-primary, #4F46E5); color: #ffffff; padding: 13px 26px; border-radius: 9px; font-weight: 700; font-size: 0.96rem; text-decoration: none;">
                            {{ $primaryText }}
                        </a>
                    @endif
                    @if(!empty($secondaryText))
                        <a href="{{ $secondaryUrl }}" style="display: inline-block; background: {{ $isDark ? 'rgba(255,255,255,0.08)' : '#ffffff' }}; color: {{ $fg }}; border: 1px solid {{ $isDark ? 'rgba(255,255,255,0.22)' : '#CBD5E1' }}; padding: 13px 26px; border-radius: 9px; font-weight: 600; font-size: 0.96rem; text-decoration: none;">
                            {{ $secondaryText }}
                        </a>
                    @endif
                </div>
            </div>
            @if($isSplit && !empty($imageUrl))
                <div style="border-radius: 14px; overflow: hidden; border: 1px solid rgba(148,163,184,0.22);">
                    <img src="{{ $imageUrl }}" alt="{{ $title }}" loading="lazy" style="width: 100%; height: auto; display: block; object-fit: cover;">
                </div>
            @endif
        </div>
    </section>
    <style>
        .rb-mod-hero-inner.is-split { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 36px; align-items: center; }
        @media (max-width: 767.98px) { .rb-mod-hero-inner.is-split { grid-template-columns: 1fr; text-align: center !important; } }
    </style>

@elseif($type === 'bento-grid')
    @php
        $heading = $md['heading'] ?? 'Why Top Investors Choose Us';
        $subheading = $md['subheading'] ?? '';
        $dark = (($md['theme'] ?? 'light') === 'dark');
        $cards = is_array($md['cards'] ?? null) ? $md['cards'] : [];
        $cardBg = $dark ? '#11182C' : 'var(--site-surface, #FFFFFF)';
        $cardFg = $dark ? '#F1F5F9' : 'var(--site-text, #111827)';
        $cardSub = $dark ? '#94A3B8' : '#64748B';
        $border = $dark ? 'rgba(148,163,184,0.18)' : '#E2E8F0';
    @endphp
    <section style="padding: 40px 24px; border-radius: var(--site-radius, 12px); background: {{ $dark ? '#0B1020' : '#F5F7FC' }}; {{ $styleStr }}">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 30px;">
            <h2 style="margin: 0 0 10px; font-weight: 800; color: {{ $cardFg }};">{{ $heading }}</h2>
            @if(!empty($subheading))
                <p style="margin: 0; color: {{ $cardSub }};">{{ $subheading }}</p>
            @endif
        </div>
        <div class="rb-bento-grid">
            @foreach($cards as $c)
                <div class="rb-bento-card {{ !empty($c['wide']) ? 'rb-bento-wide' : '' }}" style="background: {{ $cardBg }}; border: 1px solid {{ $border }}; border-radius: var(--site-radius, 12px); padding: 24px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                        <span style="width: 40px; height: 40px; border-radius: 10px; background: rgba(99,102,241,0.14); color: var(--site-primary, #4F46E5); display: inline-flex; align-items: center; justify-content: center;">
                            <i class="{{ $c['icon'] ?? 'fas fa-star' }}"></i>
                        </span>
                        @if(!empty($c['badge']))
                            <span style="font-size: 11px; font-weight: 700; letter-spacing: 0.06em; color: var(--site-accent, #6366F1);">{{ $c['badge'] }}</span>
                        @endif
                    </div>
                    <h4 style="margin: 0 0 8px; font-size: 1.08rem; font-weight: 700; color: {{ $cardFg }};">{{ $c['title'] ?? '' }}</h4>
                    <p style="margin: 0; font-size: 0.9rem; line-height: 1.55; color: {{ $cardSub }};">{{ $c['desc'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </section>
    <style>
        .rb-bento-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; max-width: 1120px; margin: 0 auto; }
        .rb-bento-wide { grid-column: span 2; }
        @media (max-width: 991.98px) { .rb-bento-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .rb-bento-wide { grid-column: span 2; } }
        @media (max-width: 767.98px) { .rb-bento-grid { grid-template-columns: 1fr; } .rb-bento-wide { grid-column: span 1; } }
    </style>

@elseif($type === 'trust-bar')
    @php
        $label = $md['label'] ?? 'AS FEATURED IN & TRUSTED BY';
        $items = array_filter(array_map('trim', explode(',', $md['items'] ?? 'Forbes, Bloomberg, TechCrunch')));
        $bgColor = $md['bgColor'] ?? '#F8FAFC';
        $textColor = $md['textColor'] ?? '#475569';
    @endphp
    <section style="background: {{ $bgColor }}; color: {{ $textColor }}; border-radius: var(--site-radius, 12px); padding: 26px 20px; text-align: center; border: 1px solid rgba(148,163,184,0.2); {{ $styleStr }}">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; opacity: 0.75; margin-bottom: 14px;">{{ $label }}</div>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 20px 36px;">
            @foreach($items as $name)
                <span style="font-size: 1.08rem; font-weight: 800; letter-spacing: -0.02em; opacity: 0.85;">{{ $name }}</span>
            @endforeach
        </div>
    </section>

@elseif($type === 'roi-calculator')
    @php
        $roiId = 'roi-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $componentId ?? uniqid());
        $title = $md['title'] ?? 'Investment Return Estimator';
        $subtitle = $md['subtitle'] ?? 'Adjust the slider to estimate your share count and illustrative future value.';
        $sharePrice = (float)($md['sharePrice'] ?? ($check->share_price ?? 10));
        if ($sharePrice <= 0) $sharePrice = 10;
        $minAmount = (float)($md['minAmount'] ?? ($check->min_investment ?? 250));
        $maxAmount = (float)($md['maxAmount'] ?? 25000);
        $defaultAmount = (float)($md['defaultAmount'] ?? 2500);
        $ctaText = $md['ctaText'] ?? 'Invest This Amount';
        $ctaUrl = $md['ctaUrl'] ?? '/invest';
        $dark = (($md['theme'] ?? 'light') === 'dark');
        $bg = $dark ? '#0B1020' : 'var(--site-surface, #FFFFFF)';
        $fg = $dark ? '#F8FAFC' : 'var(--site-text, #111827)';
        $sub = $dark ? '#94A3B8' : '#64748B';
        $tileBg = $dark ? '#141B31' : '#F8FAFC';
    @endphp
    <section id="{{ $roiId }}" style="background: {{ $bg }}; color: {{ $fg }}; border: 1px solid {{ $dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0' }}; border-radius: var(--site-radius, 12px); padding: 28px; max-width: 780px; margin: 0 auto; {{ $styleStr }}">
        <h3 style="margin: 0 0 6px; font-weight: 800; color: {{ $fg }};">{{ $title }}</h3>
        <p style="margin: 0 0 22px; font-size: 0.92rem; color: {{ $sub }};">{{ $subtitle }}</p>
        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 10px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: {{ $sub }};">Investment Amount</span>
            <strong class="roi-amount-display" style="font-size: 1.75rem; color: var(--site-primary, #4F46E5);">${{ number_format($defaultAmount) }}</strong>
        </div>
        <input type="range" class="roi-slider" min="{{ $minAmount }}" max="{{ $maxAmount }}" step="50" value="{{ $defaultAmount }}" style="width: 100%; accent-color: var(--site-primary, #4F46E5); margin-bottom: 20px; cursor: pointer;">
        <div class="rb-roi-grid" style="margin-bottom: 22px;">
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }}; text-align: center;">
                <div style="font-size: 11px; color: {{ $sub }};">Est. Shares (${{ number_format($sharePrice, 2) }}/sh)</div>
                <div class="roi-shares" style="font-weight: 800; font-size: 1.1rem;">{{ number_format(floor($defaultAmount / $sharePrice)) }}</div>
            </div>
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }}; text-align: center;">
                <div style="font-size: 11px; color: {{ $sub }};">1.5× Scenario</div>
                <div class="roi-15x" style="font-weight: 800; font-size: 1.1rem;">${{ number_format(round($defaultAmount * 1.5)) }}</div>
            </div>
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }}; text-align: center;">
                <div style="font-size: 11px; color: {{ $sub }};">2× Scenario</div>
                <div class="roi-2x" style="font-weight: 800; font-size: 1.1rem;">${{ number_format(round($defaultAmount * 2)) }}</div>
            </div>
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }}; text-align: center;">
                <div style="font-size: 11px; color: {{ $sub }};">3× Scenario</div>
                <div class="roi-3x" style="font-weight: 800; font-size: 1.1rem; color: #059669;">${{ number_format(round($defaultAmount * 3)) }}</div>
            </div>
        </div>
        <div style="text-align: center;">
            <a href="{{ $ctaUrl }}?amount={{ $defaultAmount }}" class="roi-cta-link" style="display: inline-block; background: var(--site-primary, #4F46E5); color: #ffffff; padding: 12px 28px; border-radius: 9px; font-weight: 700; text-decoration: none;">
                {{ $ctaText }}
            </a>
        </div>
    </section>
    <style>
        .rb-roi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
        @media (max-width: 767.98px) { .rb-roi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    </style>
    <script>
        (function () {
            var root = document.getElementById('{{ $roiId }}');
            if (!root) return;
            var slider = root.querySelector('.roi-slider');
            var sharePrice = {{ $sharePrice }};
            var baseUrl = @json($ctaUrl);
            function refresh() {
                var amt = parseFloat(slider.value) || 0;
                root.querySelector('.roi-amount-display').textContent = '$' + amt.toLocaleString();
                root.querySelector('.roi-shares').textContent = Math.floor(amt / sharePrice).toLocaleString();
                root.querySelector('.roi-15x').textContent = '$' + Math.round(amt * 1.5).toLocaleString();
                root.querySelector('.roi-2x').textContent = '$' + Math.round(amt * 2).toLocaleString();
                root.querySelector('.roi-3x').textContent = '$' + Math.round(amt * 3).toLocaleString();
                var link = root.querySelector('.roi-cta-link');
                if (link) link.setAttribute('href', baseUrl + '?amount=' + encodeURIComponent(amt));
            }
            if (slider) slider.addEventListener('input', refresh);
        })();
    </script>

@elseif($type === 'offering-summary')
    @php
        $statusBadge = $md['statusBadge'] ?? 'LIVE OFFERING · REG CF';
        $title = $md['title'] ?? 'Series A Growth Round';
        $subtitle = $md['subtitle'] ?? '';
        $raised = (float)($md['raisedAmount'] ?? 1845000);
        $goal = max(1, (float)($md['goalAmount'] ?? 2500000));
        $pct = min(100, (int)round(($raised / $goal) * 100));
        $minInvestment = (float)($md['minInvestment'] ?? ($check->min_investment ?? 500));
        $investorCount = (int)($md['investorCount'] ?? 1420);
        $deadlineLabel = $md['deadlineLabel'] ?? '18 Days Left';
        $ctaText = $md['ctaText'] ?? 'Invest Now';
        $ctaUrl = $md['ctaUrl'] ?? '/invest';
        $dark = (($md['theme'] ?? 'dark') === 'dark');
        $bg = $dark ? 'linear-gradient(145deg, #0B1020 0%, #19213A 100%)' : 'var(--site-surface, #FFFFFF)';
        $fg = $dark ? '#F8FAFC' : 'var(--site-text, #111827)';
        $sub = $dark ? '#94A3B8' : '#64748B';
        $tileBg = $dark ? 'rgba(255,255,255,0.06)' : '#F8FAFC';
    @endphp
    <section style="background: {{ $bg }}; color: {{ $fg }}; border: 1px solid {{ $dark ? 'rgba(148,163,184,0.22)' : '#E2E8F0' }}; border-radius: var(--site-radius, 12px); padding: clamp(22px, 3vw, 34px); max-width: 840px; margin: 0 auto; {{ $styleStr }}">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px;">
            @if(!empty($statusBadge))
                <span style="padding: 5px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: 0.06em; background: rgba(16,185,129,0.16); color: #10B981;">{{ $statusBadge }}</span>
            @endif
            @if(!empty($deadlineLabel))
                <span style="font-size: 0.85rem; font-weight: 600; color: {{ $sub }};"><i class="fas fa-clock me-1"></i>{{ $deadlineLabel }}</span>
            @endif
        </div>
        <h3 style="margin: 0 0 6px; font-weight: 800; color: {{ $fg }};">{{ $title }}</h3>
        @if(!empty($subtitle))
            <p style="margin: 0 0 22px; font-size: 0.94rem; color: {{ $sub }};">{{ $subtitle }}</p>
        @endif
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: baseline; gap: 8px; margin-bottom: 10px;">
            <div>
                <strong style="font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 800;">${{ number_format($raised) }}</strong>
                <span style="font-size: 0.9rem; color: {{ $sub }};"> raised of ${{ number_format($goal) }} goal</span>
            </div>
            <strong style="font-size: 1.05rem; color: var(--site-accent, #6366F1);">{{ $pct }}%</strong>
        </div>
        <div style="height: 11px; border-radius: 999px; background: {{ $dark ? 'rgba(255,255,255,0.12)' : '#E2E8F0' }}; overflow: hidden; margin-bottom: 22px;">
            <div style="width: {{ $pct }}%; height: 100%; background: linear-gradient(90deg, var(--site-primary, #4F46E5), var(--site-accent, #6366F1)); border-radius: 999px;"></div>
        </div>
        <div class="rb-offering-metrics" style="margin-bottom: 22px;">
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }};">
                <div style="font-size: 11px; color: {{ $sub }};">Min. Investment</div>
                <div style="font-weight: 800; font-size: 1.1rem;">${{ number_format($minInvestment) }}</div>
            </div>
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }};">
                <div style="font-size: 11px; color: {{ $sub }};">Investors</div>
                <div style="font-weight: 800; font-size: 1.1rem;">{{ number_format($investorCount) }}</div>
            </div>
            <div style="padding: 14px; border-radius: 10px; background: {{ $tileBg }};">
                <div style="font-size: 11px; color: {{ $sub }};">Status</div>
                <div style="font-weight: 800; font-size: 1.1rem; color: #10B981;">Open</div>
            </div>
        </div>
        <a href="{{ $ctaUrl }}" style="display: block; text-align: center; background: var(--site-primary, #4F46E5); color: #ffffff; padding: 14px 24px; border-radius: 10px; font-weight: 700; text-decoration: none;">
            {{ $ctaText }}
        </a>
    </section>
    @once
    <style>
        .rb-offering-metrics { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        @media (max-width: 575.98px) { .rb-offering-metrics { grid-template-columns: 1fr; } }
    </style>
    @endonce

@elseif($type === 'pricing-table')
    @php
        $heading = $md['heading'] ?? 'Choose Your Participation Tier';
        $subheading = $md['subheading'] ?? '';
        $dark = (($md['theme'] ?? 'light') === 'dark');
        $wrapBg = $dark ? '#0B1020' : '#F5F7FC';
        $cardBg = $dark ? '#11182C' : 'var(--site-surface, #FFFFFF)';
        $fg = $dark ? '#F8FAFC' : 'var(--site-text, #111827)';
        $sub = $dark ? '#94A3B8' : '#64748B';
        $border = $dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
        $tiers = is_array($md['tiers'] ?? null) ? $md['tiers'] : [];
    @endphp
    <section style="background: {{ $wrapBg }}; border-radius: var(--site-radius, 12px); padding: clamp(28px, 4vw, 48px) 24px; {{ $styleStr }}">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 30px;">
            <h2 style="margin: 0 0 8px; font-weight: 800; color: {{ $fg }};">{{ $heading }}</h2>
            @if(!empty($subheading))
                <p style="margin: 0; color: {{ $sub }};">{{ $subheading }}</p>
            @endif
        </div>
        <div class="rb-pricing-grid">
            @foreach($tiers as $t)
                @php
                    $pop = !empty($t['popular']);
                    $feats = array_filter(array_map('trim', explode("\n", $t['features'] ?? '')));
                @endphp
                <div style="background: {{ $cardBg }}; border: {{ $pop ? '2px solid var(--site-primary, #4F46E5)' : '1px solid ' . $border }}; border-radius: var(--site-radius, 12px); padding: 26px; display: flex; flex-direction: column;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <span style="font-weight: 700; font-size: 1.05rem; color: {{ $fg }};">{{ $t['name'] ?? 'Tier' }}</span>
                        @if(!empty($t['badge']))
                            <span style="font-size: 10px; font-weight: 800; padding: 3px 9px; border-radius: 999px; background: rgba(99,102,241,0.16); color: var(--site-primary, #4F46E5);">{{ $t['badge'] }}</span>
                        @endif
                    </div>
                    <div style="margin-bottom: 18px;">
                        <span style="font-size: 2rem; font-weight: 800; color: {{ $fg }};">{{ $t['price'] ?? '' }}</span>
                        @if(!empty($t['period']))
                            <span style="font-size: 0.85rem; color: {{ $sub }};"> / {{ $t['period'] }}</span>
                        @endif
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0 0 22px; flex: 1;">
                        @foreach($feats as $f)
                            <li style="font-size: 0.9rem; color: {{ $sub }}; margin-bottom: 9px; display: flex; align-items: flex-start; gap: 8px;">
                                <i class="fas fa-check-circle" style="color: #059669; margin-top: 3px;"></i>
                                <span>{{ $f }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ $t['ctaUrl'] ?? '/invest' }}" style="display: block; text-align: center; padding: 11px 18px; border-radius: 9px; font-weight: 700; font-size: 0.92rem; text-decoration: none; background: {{ $pop ? 'var(--site-primary, #4F46E5)' : 'transparent' }}; color: {{ $pop ? '#ffffff' : $fg }}; border: 1px solid {{ $pop ? 'var(--site-primary, #4F46E5)' : $border }};">
                        {{ $t['ctaText'] ?? 'Get Started' }}
                    </a>
                </div>
            @endforeach
        </div>
    </section>
    @once
    <style>
        .rb-pricing-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; max-width: 1120px; margin: 0 auto; }
        @media (max-width: 991.98px) { .rb-pricing-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 767.98px) { .rb-pricing-grid { grid-template-columns: 1fr; } }
    </style>
    @endonce

@elseif($type === 'sticky-cta')
    @php
        $stickyId = 'sticky-cta-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $componentId ?? uniqid());
        $badge = $md['badge'] ?? 'LIMITED TIME';
        $headline = $md['headline'] ?? 'Round closing soon — reserve your allocation today.';
        $ctaText = $md['ctaText'] ?? 'Invest Now';
        $ctaUrl = $md['ctaUrl'] ?? '/invest';
        $pos = ($md['position'] ?? 'bottom') === 'top' ? 'top: 0;' : 'bottom: 0;';
        $bgColor = $md['bgColor'] ?? '#0B1020';
        $textColor = $md['textColor'] ?? '#F8FAFC';
        $dismissible = !isset($md['dismissible']) || filter_var($md['dismissible'], FILTER_VALIDATE_BOOLEAN);
    @endphp
    <div id="{{ $stickyId }}" style="position: fixed; left: 0; right: 0; {{ $pos }} z-index: 1040; background: {{ $bgColor }}; color: {{ $textColor }}; border-top: 1px solid rgba(99,102,241,0.35); box-shadow: 0 -6px 24px rgba(2,6,23,0.28); padding: 12px 20px;">
        <div style="max-width: 1160px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                @if(!empty($badge))
                    <span style="padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 0.06em; background: var(--site-primary, #4F46E5); color: #ffffff;">{{ $badge }}</span>
                @endif
                <span style="font-weight: 600; font-size: 0.94rem;">{{ $headline }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <a href="{{ $ctaUrl }}" style="background: var(--site-primary, #4F46E5); color: #ffffff; padding: 9px 20px; border-radius: 8px; font-weight: 700; font-size: 0.86rem; text-decoration: none; white-space: nowrap;">
                    {{ $ctaText }}
                </a>
                @if($dismissible)
                    <button type="button" aria-label="Dismiss" onclick="var el=document.getElementById('{{ $stickyId }}');if(el)el.remove();try{sessionStorage.setItem('dismissed_{{ $stickyId }}','1');}catch(e){}" style="background: transparent; border: none; color: {{ $textColor }}; opacity: 0.7; font-size: 1.25rem; line-height: 1; cursor: pointer; padding: 4px 6px;">&times;</button>
                @endif
            </div>
        </div>
    </div>
    <script>
        try {
            if (sessionStorage.getItem('dismissed_{{ $stickyId }}') === '1') {
                var el = document.getElementById('{{ $stickyId }}');
                if (el) el.remove();
            }
        } catch (e) {}
    </script>

@elseif($type === 'testimonials')
    @php
        $heading = $md['heading'] ?? 'Trusted by Investors & Supporters';
        $subheading = $md['subheading'] ?? '';
        $dark = (($md['theme'] ?? 'light') === 'dark');
        $wrapBg = $dark ? '#0B1020' : '#F5F7FC';
        $cardBg = $dark ? '#11182C' : 'var(--site-surface, #FFFFFF)';
        $fg = $dark ? '#F8FAFC' : 'var(--site-text, #111827)';
        $sub = $dark ? '#94A3B8' : '#64748B';
        $border = $dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
        $items = is_array($md['items'] ?? null) ? $md['items'] : [];
    @endphp
    <section style="background: {{ $wrapBg }}; border-radius: var(--site-radius, 12px); padding: clamp(28px, 4vw, 48px) 24px; {{ $styleStr }}">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 30px;">
            <h2 style="margin: 0 0 8px; font-weight: 800; color: {{ $fg }};">{{ $heading }}</h2>
            @if(!empty($subheading))
                <p style="margin: 0; color: {{ $sub }};">{{ $subheading }}</p>
            @endif
        </div>
        <div class="rb-testimonials-grid">
            @foreach($items as $it)
                @php
                    $rating = max(1, min(5, (int)($it['rating'] ?? 5)));
                    $name = $it['name'] ?? 'Supporter';
                    $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 2) ?: 'RB');
                @endphp
                <div style="background: {{ $cardBg }}; border: 1px solid {{ $border }}; border-radius: var(--site-radius, 12px); padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="color: #F59E0B; font-size: 0.95rem; letter-spacing: 2px; margin-bottom: 12px;">{{ str_repeat('★', $rating) }}</div>
                        <p style="margin: 0 0 20px; font-size: 0.94rem; line-height: 1.65; color: {{ $fg }};">“{{ $it['quote'] ?? '' }}”</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 11px;">
                        <span style="width: 38px; height: 38px; border-radius: 50%; background: rgba(99,102,241,0.16); color: var(--site-primary, #4F46E5); font-weight: 800; font-size: 0.8rem; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">{{ $initials }}</span>
                        <div>
                            <div style="font-weight: 700; font-size: 0.9rem; color: {{ $fg }};">{{ $name }}</div>
                            @if(!empty($it['role']))
                                <div style="font-size: 0.78rem; color: {{ $sub }};">{{ $it['role'] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @once
    <style>
        .rb-testimonials-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; max-width: 1120px; margin: 0 auto; }
        @media (max-width: 991.98px) { .rb-testimonials-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 767.98px) { .rb-testimonials-grid { grid-template-columns: 1fr; } }
    </style>
    @endonce

@elseif($type === 'activity-ticker')
    @php
        $heading = $md['heading'] ?? 'Live Participation Activity';
        $liveSource = !isset($md['liveSource']) || filter_var($md['liveSource'], FILTER_VALIDATE_BOOLEAN);
        $limit = max(2, min(20, (int)($md['limit'] ?? 6)));
        $dark = (($md['theme'] ?? 'dark') === 'dark');
        $bg = $dark ? '#0B1020' : 'var(--site-surface, #FFFFFF)';
        $fg = $dark ? '#F8FAFC' : 'var(--site-text, #111827)';
        $sub = $dark ? '#94A3B8' : '#64748B';
        $pillBg = $dark ? '#141B31' : '#F8FAFC';
        $border = $dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';

        $feedItems = [];
        if ($liveSource && isset($check->id)) {
            try {
                $donations = \App\Models\Donation::where('website_id', $check->id)
                    ->latest()
                    ->take($limit)
                    ->get();
                foreach ($donations as $don) {
                    $donorName = trim(($don->first_name ?? '') . ' ' . (isset($don->last_name) && $don->last_name ? strtoupper(substr($don->last_name, 0, 1)) . '.' : ''));
                    if (!$donorName) $donorName = 'Supporter';
                    $amt = number_format((float)($don->amount ?? 0));
                    $when = $don->created_at ? $don->created_at->diffForHumans() : 'recently';
                    $feedItems[] = "{$donorName} contributed \${$amt} · {$when}";
                }
            } catch (\Throwable $e) {
                $feedItems = [];
            }
        }
        if (empty($feedItems)) {
            $feedItems = array_values(array_filter(array_map('trim', explode("\n", $md['fallbackItems'] ?? ''))));
        }
    @endphp
    <section style="background: {{ $bg }}; color: {{ $fg }}; border: 1px solid {{ $border }}; border-radius: var(--site-radius, 12px); padding: 22px 24px; {{ $styleStr }}">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px;">
            <span class="rb-live-dot"></span>
            <strong style="font-size: 0.96rem;">{{ $heading }}</strong>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            @foreach(array_slice($feedItems, 0, $limit) as $entry)
                <span style="padding: 8px 14px; border-radius: 999px; background: {{ $pillBg }}; border: 1px solid {{ $border }}; font-size: 0.85rem; font-weight: 500; color: {{ $fg }};">
                    {{ $entry }}
                </span>
            @endforeach
        </div>
    </section>
    @once
    <style>
        .rb-live-dot { width: 10px; height: 10px; border-radius: 50%; background: #10B981; display: inline-block; box-shadow: 0 0 0 0 rgba(16,185,129,0.7); animation: rbPulseDot 1.8s infinite; }
        @keyframes rbPulseDot { 0% { box-shadow: 0 0 0 0 rgba(16,185,129,0.7); } 70% { box-shadow: 0 0 0 8px rgba(16,185,129,0); } 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); } }
    </style>
    @endonce

@elseif($type === 'pitch-deck')
    @php
        $badge = $md['badge'] ?? 'INVESTOR DATA ROOM';
        $heading = $md['heading'] ?? 'Pitch Deck & Key Documents';
        $subheading = $md['subheading'] ?? '';
        $deckUrl = trim($md['deckUrl'] ?? '');
        $dark = (($md['theme'] ?? 'light') === 'dark');
        $bg = $dark ? '#0B1020' : 'var(--site-surface, #FFFFFF)';
        $fg = $dark ? '#F8FAFC' : 'var(--site-text, #111827)';
        $sub = $dark ? '#94A3B8' : '#64748B';
        $tileBg = $dark ? '#141B31' : '#F8FAFC';
        $border = $dark ? 'rgba(148,163,184,0.2)' : '#E2E8F0';
        $docs = [];
        foreach (explode("\n", $md['documents'] ?? '') as $line) {
            $parts = array_map('trim', explode('|', $line));
            if (!empty($parts[0])) {
                $docs[] = ['name' => $parts[0], 'url' => $parts[1] ?? '#', 'tag' => $parts[2] ?? 'PDF'];
            }
        }
    @endphp
    <section style="background: {{ $bg }}; color: {{ $fg }}; border: 1px solid {{ $border }}; border-radius: var(--site-radius, 12px); padding: clamp(22px, 3vw, 34px); max-width: 1080px; margin: 0 auto; {{ $styleStr }}">
        <div style="margin-bottom: 20px;">
            @if(!empty($badge))
                <span style="display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: 0.06em; background: rgba(99,102,241,0.16); color: var(--site-primary, #4F46E5); margin-bottom: 8px;">{{ $badge }}</span>
            @endif
            <h3 style="margin: 0 0 6px; font-weight: 800; color: {{ $fg }};">{{ $heading }}</h3>
            @if(!empty($subheading))
                <p style="margin: 0; font-size: 0.94rem; color: {{ $sub }};">{{ $subheading }}</p>
            @endif
        </div>
        @if(!empty($deckUrl))
            <div style="margin-bottom: 22px; border-radius: 10px; overflow: hidden; border: 1px solid {{ $border }}; background: {{ $tileBg }};">
                <iframe src="{{ $deckUrl }}" title="{{ $heading }}" loading="lazy" style="width: 100%; height: 460px; border: 0; display: block;"></iframe>
            </div>
        @endif
        <div class="rb-dataroom-grid">
            @foreach($docs as $doc)
                <a href="{{ $doc['url'] }}" target="_blank" rel="noopener noreferrer" style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 15px 18px; border-radius: 10px; background: {{ $tileBg }}; border: 1px solid {{ $border }}; color: {{ $fg }}; text-decoration: none; transition: border-color 0.15s ease;">
                    <div style="display: flex; align-items: center; gap: 11px; min-width: 0;">
                        <span style="padding: 4px 9px; border-radius: 6px; background: rgba(99,102,241,0.15); color: var(--site-primary, #4F46E5); font-size: 10px; font-weight: 800; flex-shrink: 0;">{{ $doc['tag'] }}</span>
                        <span style="font-weight: 600; font-size: 0.92rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $doc['name'] }}</span>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square" style="color: {{ $sub }}; font-size: 0.85rem; flex-shrink: 0;"></i>
                </a>
            @endforeach
        </div>
    </section>
    @once
    <style>
        .rb-dataroom-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        @media (max-width: 767.98px) { .rb-dataroom-grid { grid-template-columns: 1fr; } }
    </style>
    @endonce
@endif
