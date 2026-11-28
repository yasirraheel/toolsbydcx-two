@extends($activeTemplate . 'layouts.master')

@push('style')
<style>
    .dcx-user-dashboard .dcx-dashboard-action,
    .dcx-user-dashboard .product-item__button .btn {
        min-height: 42px;
        border-radius: 10px !important;
        padding: 0.65rem 1rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }

    .dcx-user-dashboard .dcx-install-step {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: .45rem;
        min-width: 9.25rem;
        padding: .42rem .8rem;
        border-radius: 8px;
        color: #111827;
        background: #fbbf24;
        border: 1px solid #fcd34d;
        box-shadow: 0 4px 12px rgba(251, 191, 36, .22);
        font-size: .76em;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: .045em;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }

    .dcx-user-dashboard .dcx-dashboard-action:hover,
    .dcx-user-dashboard .product-item__button .btn:hover,
    .dcx-user-dashboard .dcx-dashboard-action:focus-visible,
    .dcx-user-dashboard .product-item__button .btn:focus-visible {
        transform: translateY(-1px);
    }

    .dcx-user-dashboard .dcx-action-primary,
    .dcx-user-dashboard .flow-visit-platform-btn,
    .dcx-user-dashboard .social-visit-platform-btn {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        background: linear-gradient(135deg, #6366f1, #4f46e5) !important;
        border: 1px solid rgba(165, 180, 252, 0.3) !important;
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.25);
    }

    /* Keep the solid platform action readable over the purple fill. The global
       .btn--base rule also sets a text color, so this selector intentionally
       includes every button class and the icon/text descendants. */
    .dcx-user-dashboard .btn.btn--base.flow-visit-platform-btn,
    .dcx-user-dashboard .btn.btn--base.social-visit-platform-btn,
    .dcx-user-dashboard .btn.btn--base.flow-visit-platform-btn *,
    .dcx-user-dashboard .btn.btn--base.social-visit-platform-btn * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    .dcx-user-dashboard .dcx-action-primary:hover,
    .dcx-user-dashboard .flow-visit-platform-btn:hover,
    .dcx-user-dashboard .social-visit-platform-btn:hover,
    .dcx-user-dashboard .dcx-action-primary:focus-visible,
    .dcx-user-dashboard .flow-visit-platform-btn:focus-visible,
    .dcx-user-dashboard .social-visit-platform-btn:focus-visible {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        background: linear-gradient(135deg, #818cf8, #6366f1) !important;
        box-shadow: 0 10px 22px rgba(79, 70, 229, 0.38);
    }

    .dcx-user-dashboard .dcx-action-success {
        color: #6ee7b7 !important;
        background: rgba(16, 185, 129, 0.08) !important;
        border: 1px solid rgba(52, 211, 153, 0.46) !important;
    }

    .dcx-user-dashboard .dcx-action-success:hover,
    .dcx-user-dashboard .dcx-action-success:focus-visible {
        color: #d1fae5 !important;
        background: rgba(16, 185, 129, 0.18) !important;
        border-color: rgba(110, 231, 183, 0.75) !important;
    }

    .dcx-user-dashboard .dcx-action-warning {
        color: #fcd34d !important;
        background: rgba(245, 158, 11, 0.08) !important;
        border: 1px solid rgba(251, 191, 36, 0.5) !important;
    }

    .dcx-user-dashboard .dcx-action-warning:hover,
    .dcx-user-dashboard .dcx-action-warning:focus-visible {
        color: #fef3c7 !important;
        background: rgba(245, 158, 11, 0.18) !important;
        border-color: rgba(252, 211, 77, 0.8) !important;
    }

    .dcx-user-dashboard .dcx-action-secondary,
    .dcx-user-dashboard .flow-ext-missing-btn,
    .dcx-user-dashboard .social-ext-missing-btn,
    .dcx-user-dashboard .btn-copy-cookie {
        color: #93c5fd !important;
        background: rgba(59, 130, 246, 0.1) !important;
        border: 1px solid rgba(96, 165, 250, 0.45) !important;
    }

    .dcx-user-dashboard .dcx-action-secondary:hover,
    .dcx-user-dashboard .dcx-action-secondary:focus-visible,
    .dcx-user-dashboard .flow-ext-missing-btn:hover,
    .dcx-user-dashboard .flow-ext-missing-btn:focus-visible,
    .dcx-user-dashboard .social-ext-missing-btn:hover,
    .dcx-user-dashboard .social-ext-missing-btn:focus-visible,
    .dcx-user-dashboard .btn-copy-cookie:hover,
    .dcx-user-dashboard .btn-copy-cookie:focus-visible {
        color: #dbeafe !important;
        background: rgba(59, 130, 246, 0.2) !important;
        border-color: rgba(147, 197, 253, 0.75) !important;
    }

    .dcx-user-dashboard .product-item__button .btn:disabled {
        opacity: 0.6;
        transform: none;
        box-shadow: none;
    }

    @media (max-width: 575.98px) {
        .dcx-user-dashboard .product-item__button {
            width: 100%;
        }

        .dcx-user-dashboard .product-item__button .btn {
            flex: 1 1 auto;
        }
    }

    body:has(.dcx-user-dashboard) {
        --dcx-surface: #fff;
        --dcx-canvas: #f8f7f7;
        --dcx-ink: #171415;
        --dcx-muted: #61595c;
        --dcx-border: #e9e1e3;
        --dcx-accent: #cd1026;
        --dcx-soft: #fff1f2;
        --dcx-grid: #83182b0b;
    }
    html[data-theme="dark"] body:has(.dcx-user-dashboard) {
        --dcx-surface: #151214;
        --dcx-canvas: #0b090a;
        --dcx-ink: #fcf6f7;
        --dcx-muted: #bdb1b5;
        --dcx-border: #34272c;
        --dcx-accent: #ff6574;
        --dcx-soft: #32151b;
        --dcx-grid: #d6576918;
    }
    body:has(.dcx-user-dashboard) .page-wrapper {
        background: var(--dcx-canvas) !important;
        color: var(--dcx-ink);
    }
    body:has(.dcx-user-dashboard) .sidebar-card-floating,
    .dcx-user-dashboard .card {
        background: var(--dcx-surface) !important;
        border: 1px solid var(--dcx-border) !important;
        border-radius: 18px !important;
        color: var(--dcx-ink);
        box-shadow: 0 8px 24px #24091008;
    }
    body:has(.dcx-user-dashboard) .sidebar-card-floating .nav-link {
        border-radius: 10px;
    }
    body:has(.dcx-user-dashboard) .sidebar-card-floating .nav-link.active {
        background: var(--dcx-soft) !important;
        color: var(--dcx-accent) !important;
    }
    .dcx-user-dashboard .card :is(h2,h3,h4,h5,h6).text-white {
        color: var(--dcx-ink) !important;
    }
    .dcx-user-dashboard .card .text-muted {
        color: var(--dcx-muted) !important;
    }
    .dcx-user-dashboard .dcx-action-primary {
        background: #c81025 !important;
        border-color: #c81025 !important;
        box-shadow: 0 8px 18px #ab122128;
    }
    .dcx-user-dashboard .dcx-action-primary:hover,
    .dcx-user-dashboard .dcx-action-primary:focus-visible {
        background: #a60b1c !important;
        box-shadow: 0 8px 18px #ab122138;
    }
    .dcx-user-dashboard .dcx-action-success {
        background: var(--dcx-soft) !important;
        border-color: var(--dcx-border) !important;
        color: var(--dcx-accent) !important;
    }
    body:has(.dcx-user-dashboard) .sidebar-card-floating .nav-link { white-space: normal !important; min-width: 0; max-width: 100%; padding-inline: .75rem; }
    body:has(.dcx-user-dashboard) .sidebar-card-floating .nav-link span { min-width: 0; white-space: normal !important; overflow-wrap: anywhere; }
    body:has(.dcx-user-dashboard) .sidebar-card-floating .nav-link.active :is(i, span) { color: var(--dcx-accent) !important; -webkit-text-fill-color: var(--dcx-accent) !important; }
    html[data-theme] body:has(#dcx-workspace-title) .page-wrapper .sidebar-card-floating .nav-link.active, html[data-theme] body:has(#dcx-workspace-title) .page-wrapper .sidebar-card-floating .nav-link.active * { color: var(--dcx-accent) !important; -webkit-text-fill-color: var(--dcx-accent) !important; }
    .dcx-workspace-intro {
        background: radial-gradient(ellipse at 100% 0%, var(--dcx-soft), transparent 70%),
                    repeating-linear-gradient(0deg, transparent 0 31px, var(--dcx-grid) 31px 32px),
                    repeating-linear-gradient(90deg, transparent 0 31px, var(--dcx-grid) 31px 32px), var(--dcx-surface);
        border: 1px solid var(--dcx-border);
        border-radius: 22px;
        padding: clamp(24px, 5vw, 52px);
        color: var(--dcx-ink);
    }
    .dcx-workspace-label {
        color: var(--dcx-accent);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .13em;
        font-size: .82rem;
        margin: 0 0 .65rem;
    }
    .dcx-workspace-intro h1 {
        color: var(--dcx-ink) !important;
        font-size: clamp(1.85rem, 4.4vw, 3.4rem);
        line-height: 1.12;
        letter-spacing: -.045em;
        font-weight: 600;
        overflow-wrap: anywhere;
        margin: 0 0 .65rem;
    }
    .dcx-workspace-intro h1 span {
        color: var(--dcx-accent);
    }
    .dcx-workspace-description {
        color: var(--dcx-muted);
        font-size: 1rem;
        margin: 0;
    }
    html[data-theme] body:has(#dcx-workspace-title) ::selection {
        background: #bf1024 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    body:has(#dcx-workspace-title) .page-wrapper > .container-fluid { padding-top: 1rem !important; }
    body:has(#dcx-workspace-title) div:has(> .dcx-user-dashboard) > .mb-30 { margin-bottom: .75rem !important; }
    html[data-theme] body:has(#dcx-workspace-title) .page-wrapper .dcx-user-greeting {
        color: var(--dcx-ink) !important;
        -webkit-text-fill-color: var(--dcx-ink) !important;
    }
    html[data-theme] body:has(#dcx-workspace-title) .page-wrapper .dcx-user-greeting :is(span,i),
    html[data-theme] body:has(#dcx-workspace-title) .page-wrapper [data-theme-toggle] :is(span,i,svg) {
        color: var(--dcx-accent) !important;
        -webkit-text-fill-color: var(--dcx-accent) !important;
    }
    html[data-theme] body:has(#dcx-workspace-title) .page-wrapper div:has(> .dcx-user-greeting) > .badge {
        background: var(--dcx-soft) !important;
        color: var(--dcx-accent) !important;
        border-color: var(--dcx-accent) !important;
    }
    html[data-theme] .dcx-user-dashboard .dcx-workspace-intro {
        border-radius: 16px;
        padding: clamp(16px, 2.4vw, 28px);
        margin-bottom: 1rem !important;
    }
    html[data-theme] .dcx-user-dashboard .dcx-workspace-intro h1 {
        font-size: clamp(1.4rem, 2.6vw, 2.15rem);
        margin-bottom: .35rem;
    }
    html[data-theme] .dcx-user-dashboard .dcx-workspace-label {
        color: var(--dcx-accent) !important;
        margin-bottom: .35rem;
    }
    html[data-theme] .dcx-user-dashboard .dcx-workspace-description { font-size: .92rem; }
    html[data-theme] .dcx-user-dashboard :is(.card a.text--primary, .card .las) {
        color: var(--dcx-accent) !important;
    }
</style>
@endpush

@section('content')
    <div class="dashboard-section dcx-user-dashboard">
        <section class="dcx-workspace-intro mb-4" aria-labelledby="dcx-workspace-title">
            <p class="dcx-workspace-label">@lang('Your workspace')</p>
            <h1 id="dcx-workspace-title">@lang('Welcome back'), <span>{{ auth()->user()->username }}</span></h1>
            <p class="dcx-workspace-description">@lang('Manage your subscription, check your access, and find your tools in one place.')</p>
        </section>
        {{-- Subscription Expiry Calculation --}}
        @php
            $expiryDate = auth()->user()->expires_at ?: auth()->user()->created_at->addDays(30);
            $isExpired = auth()->user()->expires_at ? now()->greaterThanOrEqualTo($expiryDate) : false;
            if (!auth()->user()->expires_at && !auth()->user()->is_trial) {
                $isExpired = now()->greaterThanOrEqualTo($expiryDate);
            }
            if (auth()->user()->is_trial && auth()->user()->pending_trial_minutes > 0) {
                $isExpired = false;
            }

            $diffInDays = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($expiryDate)->startOfDay(), false);
            $diffInHours = now()->diffInHours(\Carbon\Carbon::parse($expiryDate), false);
            
            if ($isExpired) {
                $validityText = 'Expired';
            } elseif (auth()->user()->is_trial && auth()->user()->pending_trial_minutes > 0) {
                $validityText = 'Trial Pending';
            } elseif ($diffInDays > 1) {
                $validityText = $diffInDays . ' Days Left';
            } elseif ($diffInDays == 1) {
                $validityText = '1 Day Left';
            } elseif ($diffInHours > 0) {
                $validityText = $diffInHours . ' Hours Left';
            } else {
                $validityText = 'Expires Today';
            }

            $flowAccount = $flowAccount ?? null;
        @endphp

        @if($isExpired)
            <div class="alert alert-danger mb-4 shadow-sm" role="alert" style="font-size: 1rem; padding: 16px 20px; border-left: 5px solid #dc3545; background-color: rgba(220, 53, 69, 0.15); color: #ff8585; border-radius: 8px;">
                <i class="las la-exclamation-triangle me-2" style="font-size: 1.4rem; vertical-align: middle;"></i>
                <strong>@lang('Subscription Expired'):</strong> @lang('Your access validity has expired. Please contact support or purchase a plan to renew your tools.')
            </div>
        @endif

        {{-- App Native Dashboard Items (Matching Sleek Reseller Stat Cards) --}}
        <div class="row g-4 mb-4">
            {{-- Current Plan Card --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card p-3 h-100" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(99, 102, 241, 0.03)); border-color: rgba(99, 102, 241, 0.3);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">@lang('Current Plan')</span>
                        <div style="width: 38px; height: 38px; border-radius: 8px; background: rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; color: #818cf8;">
                            <i class="las la-crown fs-4"></i>
                        </div>
                    </div>
                    <h3 class="text-white fw-bold mb-1">
                        @if(auth()->user()->is_trial)
                            @if(auth()->user()->pending_trial_minutes > 0)
                                @lang('Trial Pending')
                            @else
                                @lang('Trial Active')
                            @endif
                        @else
                            {{ $user->plan ? __($user->plan->name) : __('Free / No plan') }}
                        @endif
                    </h3>
                    <div class="mt-auto pt-2 text-muted small">
                        <a href="{{ route('plans') }}" class="text--primary fw-semibold"><i class="las la-arrow-right"></i> @lang('View Plans')</a>
                    </div>
                </div>
            </div>
            
            {{-- Validity Remaining Card --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card p-3 h-100" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.03)); border-color: rgba(16, 185, 129, 0.3);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">@lang('Validity Remaining')</span>
                        <div style="width: 38px; height: 38px; border-radius: 8px; background: rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; color: #34d399;">
                            <i class="las la-clock fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1 {{ $isExpired ? 'text-danger' : 'text-white' }}">
                        {{ $validityText }}
                    </h3>
                    <div class="mt-auto pt-2 text-muted small">
                        <i class="las la-calendar text--success"></i> {{ showDateTime($expiryDate, 'd M Y') }}
                    </div>
                </div>
            </div>

            {{-- Assigned Tools Card --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card p-3 h-100" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(59, 130, 246, 0.03)); border-color: rgba(59, 130, 246, 0.3);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">@lang('Assigned Tools')</span>
                        <div style="width: 38px; height: 38px; border-radius: 8px; background: rgba(59, 130, 246, 0.2); display: flex; align-items: center; justify-content: center; color: #60a5fa;">
                            <i class="las la-cubes fs-4"></i>
                        </div>
                    </div>
                    <h3 class="text-white fw-bold mb-1">
                        {{ $assignedToolsCount }} <small class="fs-6 text-muted">@lang('Unlocked')</small>
                    </h3>
                    <div class="mt-auto pt-2 text-muted small">
                        <i class="las la-check-circle text-success"></i> @lang('Active on your account')
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Action Cards (Matching Reseller Dashboard Feature Cards) --}}
        <div class="row g-4 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="card p-4 h-100" style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 12px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; color: #818cf8;">
                            <i class="las la-crown fs-4"></i>
                        </div>
                        <h5 class="text-white mb-0 fw-bold">@lang('Subscription Plans')</h5>
                    </div>
                    <p class="text-muted small mb-3">
                        @lang('Unlock more premium AI tools, SEO utilities, and marketing platforms with instant activation.')
                    </p>
                    <a href="{{ route('plans') }}" class="btn dcx-dashboard-action dcx-action-primary w-100 fw-bold py-2 mt-auto">
                        <i class="las la-rocket me-1"></i> @lang('Browse Available Plans')
                    </a>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card p-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 12px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; color: #34d399;">
                            <i class="las la-wallet fs-4"></i>
                        </div>
                        <h5 class="text-white mb-0 fw-bold">@lang('Recharge Funds')</h5>
                    </div>
                    <p class="text-muted small mb-3">
                        @lang('Easily deposit funds into your account wallet to purchase or renew platform subscriptions.')
                    </p>
                    <a href="{{ route('user.deposit.index') }}" class="btn dcx-dashboard-action dcx-action-success w-100 fw-bold py-2 mt-auto">
                        <i class="las la-plus-circle me-1"></i> @lang('Deposit Funds Now')
                    </a>
                </div>
            </div>

            @if($user->gemini_access)
                <div class="col-md-6">
                    <div class="card p-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 12px;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(245, 158, 11, 0.2); display: flex; align-items: center; justify-content: center; color: #fbbf24;">
                                <i class="las la-magic fs-4"></i>
                            </div>
                            <h5 class="text-white mb-0 fw-bold">@lang('Gemini')</h5>
                        </div>
                        <p class="text-muted small mb-3">@lang('Open Gemini using the access assigned to your account.')</p>
                        <a href="{{ route('user.gemini') }}" target="_blank" rel="noopener" class="btn dcx-gemini-action dcx-dashboard-action dcx-action-warning w-100 fw-bold py-2 mt-auto">
                            <i class="las la-external-link-alt me-1"></i> @lang('Open Gemini')
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Browser extension downloads --}}
        <div class="row g-4 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="card p-4 h-100" style="background: rgba(124, 58, 237, 0.06); border: 1px solid rgba(124, 58, 237, 0.28); border-radius: 12px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(124, 58, 237, 0.2); display: flex; align-items: center; justify-content: center; color: #c4b5fd;">
                            <i class="las la-shield-alt fs-4"></i>
                        </div>
                        <h5 class="text-white mb-0 fw-bold">@lang('1. ToolsByDcx Flow Guard') <span class="dcx-install-step dcx-install-step-first">@lang('Install First')</span></h5>
                    </div>
                    <p class="text-muted small mb-3">@lang('Install this protection extension first. Then install Flow Main as step 2.')</p>
                    <a href="{{ route('flow-guard.download') }}" class="btn dcx-dashboard-action dcx-action-primary d-inline-flex align-items-center justify-content-center text-nowrap w-100 mt-auto">
                        <i class="las la-download me-1"></i> @lang('Download Flow Guard (Step 1)')
                    </a>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card p-4 h-100" style="background: rgba(124, 58, 237, 0.06); border: 1px solid rgba(124, 58, 237, 0.28); border-radius: 12px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(124, 58, 237, 0.2); display: flex; align-items: center; justify-content: center; color: #c4b5fd;">
                            <i class="las la-bolt fs-4"></i>
                        </div>
                        <h5 class="text-white mb-0 fw-bold">@lang('2. ToolsByDcx Flow Main') <span class="dcx-install-step dcx-install-step-second">@lang('Install Second')</span></h5>
                    </div>
                    <p class="text-muted small mb-3">@lang('Install this automated sign-in extension only after Flow Guard is installed.')</p>
                    <a href="{{ route('flow-guard.main-download') }}" class="btn dcx-dashboard-action dcx-action-primary d-inline-flex align-items-center justify-content-center text-nowrap w-100 mt-auto">
                        <i class="las la-download me-1"></i> @lang('Download Flow Main (Step 2)')
                    </a>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                @php
                    $socialExtVersion = \App\Models\ExtensionHistory::where('type', 'social')->where('is_current', true)->value('version')
                        ?: (\App\Models\ExtensionHistory::where('type', 'social')->orderByDesc('id')->value('version')
                        ?: (gs('min_extension_version') ?: '2.8.16'));
                @endphp
                <div class="card p-4 h-100" style="background: rgba(14, 165, 233, 0.06); border: 1px solid rgba(14, 165, 233, 0.28); border-radius: 12px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(14, 165, 233, 0.2); display: flex; align-items: center; justify-content: center; color: #7dd3fc;">
                            <i class="las la-comments fs-4"></i>
                        </div>
                        <h5 class="text-white mb-0 fw-bold">@lang('ToolsByDcx Social Extension') <span class="badge bg-info text-dark ms-1" style="font-size: 11px; vertical-align: middle;">v{{ $socialExtVersion }}</span></h5>
                    </div>
                    <p class="text-muted small mb-3">@lang('Install this extension to use your assigned ChatGPT and social platform accounts securely.')</p>
                    <a href="{{ route('extension.download', ['filename' => 'toolsbydcx-ext.zip']) }}" class="btn dcx-dashboard-action dcx-action-primary d-inline-flex align-items-center justify-content-center text-nowrap w-100 mt-auto">
                        <i class="las la-download me-1"></i> @lang('Download Social Extension') (v{{ $socialExtVersion }})
                    </a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mb-4">
            <a href="#" data-dcx-open-edge-extensions class="btn dcx-dashboard-action dcx-action-primary d-inline-flex align-items-center justify-content-center text-nowrap px-4" onclick="event.preventDefault(); window.postMessage({source: 'DCX_FLOW_WEBSITE', type: 'OPEN_EDGE_EXTENSIONS'}, window.location.origin);">
                <i class="las la-puzzle-piece me-2"></i> @lang('Open Extensions')
            </a>
        </div>

        {{-- Accessible Tools & Platforms Section --}}
        <div class="row">
            <div class="col-12">
                <div class="card custom--card" style="border-radius: 12px;">
                    <div class="card-header d-flex justify-content-between align-items-center py-3">
                        <h5 class="card-title text-white mb-0">
                            <i class="las la-cubes text--primary me-2"></i> @lang('Accessible Tools & Platforms')
                        </h5>
                        <span class="badge bg--primary px-3 py-2 fw-semibold">
                            <i class="las la-check-circle me-1"></i> {{ $assignedToolsCount }} @lang('Tools Unlocked')
                        </span>
                    </div>
                    <div class="card-body">
                        @if($flowAccess)
                            <div class="dcx-tool-card product-item">
                                <div class="product-item__wrapper flex-grow-1 align-items-center" style="min-width: 0;">
                                    <div class="product-item__thumb flex-shrink-0" style="width: 70px; margin-right: 15px;">
                                        <div style="width: 70px; height: 70px; background: rgba(124, 58, 237, 0.12); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                            <i class="las la-bolt" style="font-size: 2.8rem; color: #a78bfa;"></i>
                                        </div>
                                    </div>
                                    <div class="product-item__content flex-grow-1 ps-0" style="width: auto; min-width: 0;">
                                        <h4 class="product-item__title d-flex align-items-center mb-0">
                                            <span class="text--base">@lang('Google Flow')</span>
                                        </h4>
                                        <div class="mt-1 d-flex align-items-center flex-wrap gap-2 text-muted small" style="line-height: 1.4;">
                                            @if($flowAccount)
                                                <span class="d-inline-flex align-items-center text-nowrap"><i class="las la-user-check text--base me-1"></i>@lang('Account'):&nbsp;<strong class="text-white">{{ $flowAccount->label ?: $flowAccount->email }}</strong></span>
                                            @else
                                                <span class="d-inline-flex align-items-center text-nowrap"><i class="las la-info-circle text--warning me-1"></i>@lang('Plan access enabled; Flow account assignment pending')</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center flex-wrap flex-shrink-0">
                                    <div class="product-item__button d-flex align-items-center gap-2">
                                        @if($isExpired)
                                            <button type="button" class="btn btn--secondary text-nowrap" disabled style="opacity: 0.6; cursor: not-allowed;">
                                                <i class="las la-ban me-1"></i> <span class="btn-text">@lang('Expired')</span>
                                            </button>
                                        @elseif($flowAccount)
                                            <a href="{{ route('user.extensions') }}" class="btn btn-outline--base flow-ext-missing-btn d-inline-flex align-items-center justify-content-center text-nowrap">
                                                <i class="las la-puzzle-piece me-1"></i> <span class="btn-text">@lang('Extension Required')</span>
                                            </a>
                                            <button type="button" class="btn btn--base flow-visit-platform-btn d-inline-flex align-items-center justify-content-center text-nowrap" style="display: none !important;">
                                                <i class="las la-external-link-square-alt me-1"></i> <span class="btn-text">@lang('Visit Platform')</span>
                                            </button>
                                        @else
                                            <span class="badge badge--warning">@lang('Flow account required')</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($user->gemini_access)
                            <div class="dcx-tool-card product-item">
                                <div class="product-item__wrapper flex-grow-1 align-items-center" style="min-width: 0;">
                                    <div class="product-item__thumb flex-shrink-0" style="width: 70px; margin-right: 15px;">
                                        <div style="width: 70px; height: 70px; background: rgba(245, 158, 11, 0.12); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                            <i class="las la-magic" style="font-size: 2.8rem; color: #fbbf24;"></i>
                                        </div>
                                    </div>
                                    <div class="product-item__content flex-grow-1 ps-0" style="width: auto; min-width: 0;">
                                        <h4 class="product-item__title d-flex align-items-center mb-0">
                                            <span class="text--base">@lang('Gemini')</span>
                                        </h4>
                                        <div class="mt-1 d-flex align-items-center flex-wrap gap-2 text-muted small" style="line-height: 1.4;">
                                            <span class="d-inline-flex align-items-center text-nowrap"><i class="las la-check-circle text--success me-1"></i>@lang('Website access enabled')</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center flex-wrap flex-shrink-0">
                                    <a href="{{ route('user.gemini') }}" target="_blank" rel="noopener" class="btn dcx-gemini-action btn--warning d-inline-flex align-items-center justify-content-center text-nowrap">
                                        <i class="las la-external-link-alt me-1"></i> <span class="btn-text">@lang('Open Gemini')</span>
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if(@$isAdmin && !empty($adminAccounts) && $adminAccounts->isNotEmpty())
                            @foreach ($adminAccounts as $acc)
                                @php
                                    $platformObj = $acc->socialMedia;
                                    $instructions = $platformObj->instructions ?: $acc->instructions;
                                @endphp
                                <div class="dcx-tool-card product-item">
                                    <div class="product-item__wrapper flex-grow-1 align-items-center" style="min-width: 0;">
                                        <div class="product-item__thumb flex-shrink-0" style="width: 70px; margin-right: 15px;">
                                            <div style="width: 70px; height: 70px; background: rgba(108, 99, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                                <i class="las la-globe" style="font-size: 2.8rem; color: var(--base-color, #6c63ff);"></i>
                                            </div>
                                        </div>
                                        <div class="product-item__content flex-grow-1 ps-0" style="width: auto; min-width: 0;">
                                            <h4 class="product-item__title d-flex align-items-center mb-0">
                                                <span class="text--base">{{ __($platformObj->name) }} ({{ __($acc->title) }})</span>
                                            </h4>
                                            @if($instructions)
                                                <div class="mt-1 text-muted small" style="line-height: 1.4;">
                                                    <i class="las la-info-circle text--base me-1"></i>{{ $instructions }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap flex-shrink-0">
                                        <div class="product-item__button d-flex align-items-center gap-2">
                                            <a href="{{ route('user.extensions') }}" class="btn btn-outline--base social-ext-missing-btn d-inline-flex align-items-center justify-content-center text-nowrap">
                                                <i class="las la-puzzle-piece me-1"></i> <span class="btn-text">@lang('Extension Required')</span>
                                            </a>
                                            <button type="button"
                                                    class="btn btn--base social-visit-platform-btn btn-inject-access d-inline-flex align-items-center justify-content-center text-nowrap"
                                                    data-platform-id="{{ $platformObj->id }}"
                                                    data-account-id="{{ $acc->id }}"
                                                    style="display: none !important;">
                                                <i class="las la-external-link-alt me-1"></i>
                                                <span class="btn-text">@lang('Open') {{ __($platformObj->name) }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            @php
                                $platformCounters = [];
                                $isExclusive = (bool) auth()->user()->is_exclusive || (bool) @$isAdmin;
                            @endphp
                            @forelse ($assignedAccounts as $acc)
                                @php
                                    $platform = $acc->socialMedia;
                                    $pId = $acc->social_media_id;
                                    $instructions = $platform->instructions ?: $acc->instructions;
                                    $platformAccCount = $assignedAccounts->where('social_media_id', $pId)->count();
                                    
                                    $platformCounters[$pId] = ($platformCounters[$pId] ?? 0) + 1;
                                    $accIndexNumber = $platformCounters[$pId];
                                @endphp
                                <div class="dcx-tool-card product-item">
                                    <div class="product-item__wrapper flex-grow-1 align-items-center" style="min-width: 0;">
                                        <div class="product-item__thumb flex-shrink-0" style="width: 70px; margin-right: 15px;">
                                            <div style="width: 70px; height: 70px; background: rgba(108, 99, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                                <i class="las la-globe" style="font-size: 2.8rem; color: var(--base-color, #6c63ff);"></i>
                                            </div>
                                        </div>
                                        <div class="product-item__content flex-grow-1 ps-0" style="width: auto; min-width: 0;">
                                            <h4 class="product-item__title d-flex align-items-center mb-0">
                                                @if($platformAccCount > 1)
                                                    <span class="text--base">{{ __($platform->name) }} #{{ $accIndexNumber }}</span>
                                                @else
                                                    <span class="text--base">{{ __($platform->name) }}</span>
                                                @endif
                                            </h4>
                                            @if($instructions)
                                                <div class="mt-1 text-muted small" style="line-height: 1.4;">
                                                    <i class="las la-info-circle text--base me-1"></i>{{ $instructions }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap flex-shrink-0">
                                        <div class="product-item__button d-flex align-items-center gap-2">
                                            @if($isExpired)
                                                <button type="button" class="btn btn--secondary text-nowrap" disabled style="opacity: 0.6; cursor: not-allowed;">
                                                    <i class="las la-ban me-1"></i> <span class="btn-text">@lang('Expired')</span>
                                                </button>
                                            @else
                                                <a href="{{ route('user.extensions') }}" class="btn btn-outline--base social-ext-missing-btn d-inline-flex align-items-center justify-content-center text-nowrap">
                                                    <i class="las la-puzzle-piece me-1"></i> <span class="btn-text">@lang('Extension Required')</span>
                                                </a>
                                                <button type="button"
                                                        class="btn btn--base social-visit-platform-btn btn-inject-access d-inline-flex align-items-center justify-content-center text-nowrap"
                                                        data-platform-id="{{ $pId }}"
                                                        data-account-id="{{ $acc->id }}"
                                                        style="display: none !important;">
                                                    <i class="las la-external-link-alt me-1"></i>
                                                    <span class="btn-text">@lang('Open') {{ __($platform->name) }}</span>
                                                </button>
                                                @if($isExclusive)
                                                    
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                @unless($flowAccess)
                                    <div class="text-center py-5">
                                        <div class="card custom--card border-0">
                                            <div class="card-body py-5">
                                                <i class="las la-folder-open mb-3" style="font-size: 3rem; color: #888;"></i>
                                                <h5 class="text-muted">@lang('You currently do not have access to any platforms.')</h5>
                                                <p class="text-muted">@lang('Please purchase a plan to unlock premium platforms.')</p>
                                            </div>
                                        </div>
                                    </div>
                                @endunless
                            @endforelse
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function($){
        "use strict";

        function fallbackCopyText(text) {
            let textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
            } catch (err) {}
            document.body.removeChild(textArea);
        }

        $('.btn-copy-cookie').on('click', function(e) {
            e.preventDefault();
            let btn = $(this);
            let btnText = btn.find('.btn-copy-text');
            let originalText = btnText.text();
            let platformId = btn.data('platform-id');
            let accountId = btn.data('account-id');

            btn.prop('disabled', true);
            btnText.text('Fetching...');

            let ajaxUrl = '{{ url("api/extension/cookies") }}/' + platformId;
            if (accountId) {
                ajaxUrl += '/' + accountId;
            }

            $.ajax({
                url: ajaxUrl,
                type: 'GET',
                success: function(response) {
                    if (response.success && response.cookies) {
                        let jsonCookies = JSON.stringify(response.cookies, null, 2);
                        
                        function copySuccess() {
                            notify('success', 'Cookie copied to clipboard in JSON format!');
                            btnText.text('Copied!');
                            setTimeout(function() {
                                btn.prop('disabled', false);
                                btnText.text(originalText);
                            }, 2500);
                        }

                        if (navigator.clipboard && window.isSecureContext) {
                            navigator.clipboard.writeText(jsonCookies).then(function() {
                                copySuccess();
                            }).catch(function() {
                                fallbackCopyText(jsonCookies);
                                copySuccess();
                            });
                        } else {
                            fallbackCopyText(jsonCookies);
                            copySuccess();
                        }
                    } else {
                        notify('error', response.message || 'Failed to fetch cookie data.');
                        btn.prop('disabled', false);
                        btnText.text(originalText);
                    }
                },
                error: function(xhr) {
                    let msg = 'Failed to fetch cookie data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    notify('error', msg);
                    btn.prop('disabled', false);
                    btnText.text(originalText);
                }
            });
        });

        // 1. Social Extension Detection & Toggle
        function checkSocialDashboard() {
            var isSocialInstalled = document.documentElement.getAttribute('data-dcx-social-installed') === '1' ||
                                    $('meta[name="toolsbydcx-social-extension-installed"]').length > 0;
            if (isSocialInstalled) {
                $('.social-visit-platform-btn').attr('style', 'display: inline-flex !important;');
                $('.social-ext-missing-btn').attr('style', 'display: none !important;');
                return true;
            }
            return false;
        }

        // 2. Flow Extension Detection & Toggle
        function checkFlowDashboard() {
            var isFlowInstalled = document.documentElement.getAttribute('data-dcx-ext-bridge') === '1' ||
                                  document.documentElement.getAttribute('data-bf-ext-bridge') === '1' ||
                                  document.documentElement.getAttribute('data-dcx-flow-installed') === '1' ||
                                  $('meta[name="toolsbydcx-flow-extension-installed"]').length > 0;
            if (isFlowInstalled) {
                $('.flow-visit-platform-btn').attr('style', 'display: inline-flex !important;');
                $('.flow-ext-missing-btn').attr('style', 'display: none !important;');
                return true;
            }
            return false;
        }

        window.addEventListener('message', function(event) {
            if (event.source !== window || event.origin !== location.origin) return;
            if (event.data?.type === '__dcx_social_pong__') {
                checkSocialDashboard();
            }
            if (event.data?.type === 'DCX_FLOW_EXTENSION_PRESENT' || event.data?.type === 'DCX_FLOW_STATUS_REPLY' || event.data?.type === '__dcx_ext_pong__') {
                checkFlowDashboard();
            }
        });

        // Run checks
        checkSocialDashboard();
        checkFlowDashboard();
        window.postMessage({ type: '__dcx_social_ping__' }, location.origin);
        window.postMessage({ type: '__dcx_ext_ping__', requestId: 'dash-detect' }, location.origin);
        setTimeout(function() { checkSocialDashboard(); checkFlowDashboard(); }, 300);
        setTimeout(function() { checkSocialDashboard(); checkFlowDashboard(); }, 800);
        setTimeout(function() { checkSocialDashboard(); checkFlowDashboard(); }, 1500);

        // Flow Visit Platform Click Handler
        $(document).on('click', '.flow-visit-platform-btn', function(e) {
            e.preventDefault();
            var btn = $(this);
            btn.prop('disabled', true);
            var originalHtml = btn.html();
            btn.html('<i class="las la-spinner la-spin me-1"></i> <span class="btn-text">Opening Flow...</span>');

            window.postMessage({
                type: 'DCX_FLOW_START',
                userId: @json(auth()->id()),
                requestId: (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : 'flow-' + Date.now(),
                consent: true
            }, location.origin);

            setTimeout(function() {
                btn.prop('disabled', false);
                btn.html(originalHtml);
            }, 3500);
        });

        $('.btn-inject-access').on('click', function(e) {
            e.preventDefault();
            let btn = $(this);
            let btnText = btn.find('.btn-text');
            let originalText = btnText.text();
            let platformId = btn.data('platform-id');
            let accountId = btn.data('account-id');
            
            // Check if Social extension is installed
            var isSocialInstalled = document.documentElement.getAttribute('data-dcx-social-installed') === '1' ||
                                    $('meta[name="toolsbydcx-social-extension-installed"]').length > 0;
            if (!isSocialInstalled) {
                notify('error', 'ToolsByDcx Social Extension is not installed or enabled.');
                return;
            }

            btn.prop('disabled', true);
            btnText.text('Loading...');

            let ajaxUrl = '{{ url("api/extension/cookies") }}/' + platformId;
            if (accountId) {
                ajaxUrl += '/' + accountId;
            }

            $.ajax({
                url: ajaxUrl,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        btnText.text('Injecting...');
                        
                        // Send custom event to extension's content.js
                        let event = new CustomEvent('ToolsByDcxInject', {
                            detail: {
                                platform: response.platform,
                                cookies: response.cookies
                            }
                        });
                        window.dispatchEvent(event);
                        
                        setTimeout(function() {
                            btn.prop('disabled', false);
                            btnText.text('Opened');
                            setTimeout(() => btnText.text(originalText), 3000);
                        }, 1500);
                    } else {
                        notify('error', response.message || 'Failed to fetch access credentials.');
                        btn.prop('disabled', false);
                        btnText.text(originalText);
                    }
                },
                error: function(xhr) {
                    let msg = 'Failed to process request.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    notify('error', msg);
                    btn.prop('disabled', false);
                    btnText.text(originalText);
                }
            });
        });
    })(jQuery);
</script>
@endpush

