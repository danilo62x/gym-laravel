@props([
    'plan' => [],
    'href' => null,
    'cta' => null,
])
{{-- Plan pricing card. $plan is a PHP array (mirrors gym/react PlanCard).
     $cta: optional already-translated string (else uses plansPage.choose).
     $href: optional link target for the CTA (else a no-op button). --}}
@php($popular = !empty($plan['popular']))
<div class="relative flex flex-col rounded-2xl border p-6 shadow-theme-sm surface-card {{ $popular ? 'border-brand-500 ring-1 ring-brand-500' : 'border-themed' }}">
    @if ($popular)
        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-brand-500 px-3 py-1 text-xs font-semibold text-white shadow-theme-sm"
            x-text="$t('plansPage.popular')"></span>
    @endif

    <div class="flex items-center gap-3">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-icon name="award" :size="22" />
        </span>
        <div>
            <h3 class="text-lg font-bold text-heading">{{ $plan['name'] }}</h3>
            <p class="text-xs text-muted" x-text="$t('planPeriods.{{ $plan['period'] }}')"></p>
        </div>
    </div>

    <div class="mt-5">
        <span class="text-title-sm font-bold text-heading" x-text="$currency({{ $plan['monthly'] }})"></span>
        <span class="text-sm text-muted" x-text="$t('common.perMonth')"></span>
        @if ($plan['period'] !== 'mensal')
            <p class="mt-1 text-xs text-muted"
                x-text="$t('plansPage.billedPeriod', { value: $currency({{ $plan['price'] }}), period: $t('planPeriods.{{ $plan['period'] }}').toLowerCase() })"></p>
        @endif
    </div>

    <ul class="mt-5 flex-1 space-y-3 text-sm">
        @foreach ($plan['features'] as $f)
            <li class="flex items-center gap-2.5 text-body">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15">
                    <x-icon name="check" :size="13" :strokeWidth="2.5" />
                </span>
                <span x-text="$t('plans.features.{{ $f }}')"></span>
            </li>
        @endforeach
    </ul>

    @php($btnClass = $popular ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800')
    @if ($href)
        <a href="{{ $href }}" class="mt-6 flex h-11 w-full items-center justify-center rounded-lg text-sm font-medium transition {{ $btnClass }}"
            x-text="@js($cta) || $t('plansPage.choose')"></a>
    @else
        <span class="mt-6 flex h-11 w-full items-center justify-center rounded-lg text-sm font-medium {{ $btnClass }}"
            x-text="@js($cta) || $t('plansPage.choose')"></span>
    @endif
</div>
