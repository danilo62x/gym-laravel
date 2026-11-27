<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($modalities = \App\Support\GyData::modalities())
    @php($plans = \App\Support\GyData::plans())
    @php($stats = [['value' => '1.2k+', 'key' => 'stat1'], ['value' => '10', 'key' => 'stat2'], ['value' => '120+', 'key' => 'stat3'], ['value' => '4.9★', 'key' => 'stat4']])
    @php($structureIcons = ['dumbbell', 'heart-pulse', 'shield-check', 'scan'])

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:py-24 lg:px-8">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="flame" :size="14" /> <span x-text="$t('landing.hero.badge')"></span>
                </span>
                <h1 class="mt-5 text-title-md font-bold text-heading sm:text-title-lg" x-text="$t('landing.hero.title')"></h1>
                <p class="mt-4 max-w-lg text-base text-muted sm:text-lg" x-text="$t('landing.hero.subtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white shadow-theme-md transition hover:bg-brand-600">
                        <x-icon name="dumbbell" :size="18" /> <span x-text="$t('landing.hero.ctaPrimary')"></span>
                    </a>
                    <a href="{{ route('plans') }}" class="flex h-12 items-center rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('landing.hero.ctaSecondary')"></a>
                </div>
                <div class="mt-10 grid grid-cols-4 gap-4">
                    @foreach ($stats as $s)
                        <div>
                            <p class="text-title-sm font-bold text-heading">{{ $s['value'] }}</p>
                            <p class="text-xs text-muted" x-text="$t('landing.hero.{{ $s['key'] }}')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=720&h=560&fit=crop&q=70&auto=format" alt="" class="w-full rounded-3xl object-cover shadow-theme-xl" />
                <div class="surface-card absolute -bottom-6 -left-6 hidden items-center gap-3 rounded-2xl border p-4 shadow-theme-lg sm:flex">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15">
                        <x-icon name="heart-pulse" :size="22" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-heading">+1.200</p>
                        <p class="text-xs text-muted" x-text="$t('landing.hero.stat1')"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modalities --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.modalities.title')"></h2>
            <p class="mt-2 text-muted" x-text="$t('landing.modalities.subtitle')"></p>
        </div>
        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($modalities as $m)
                <div class="flex flex-col items-center gap-3 rounded-2xl border border-themed p-5 text-center shadow-theme-sm transition surface-card hover:-translate-y-1 hover:shadow-theme-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl" style="background-color: {{ $m['color'] }}1f; color: {{ $m['color'] }}">
                        <x-icon name="{{ $m['icon'] }}" :size="24" />
                    </span>
                    <span class="text-sm font-semibold text-heading" x-text="$t('modalities.{{ $m['id'] }}')"></span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Structure --}}
    <section class="bg-gray-50 dark:bg-white/5">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.structure.title')"></h2>
                <p class="mt-2 text-muted" x-text="$t('landing.structure.subtitle')"></p>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" x-data="{ items: $tArray('landing.structure.items') }">
                @foreach ($structureIcons as $i => $icon)
                    <div class="rounded-2xl border border-themed p-6 shadow-theme-sm surface-card" x-data="{ item: items[{{ $i }}] || {} }">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $icon }}" :size="22" />
                        </span>
                        <h3 class="mt-4 font-semibold text-heading" x-text="item.title"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="item.desc"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Plans --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.plansTitle')"></h2>
            <p class="mt-2 text-muted" x-text="$t('landing.plansSubtitle')"></p>
        </div>
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($plans as $p)
                <x-gym.plan-card :plan="$p" />
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="bg-gray-50 dark:bg-white/5">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-title-sm font-bold text-heading" x-text="$t('landing.testimonials.title')"></h2>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3" x-data="{ items: $tArray('landing.testimonials.items') }">
                @for ($i = 0; $i < 3; $i++)
                    <div class="rounded-2xl border border-themed p-6 shadow-theme-sm surface-card" x-data="{ tst: items[{{ $i }}] || {} }">
                        <div class="flex gap-0.5 text-warning-400">
                            @for ($k = 0; $k < 5; $k++)<x-icon name="star" :size="16" class="fill-current" />@endfor
                        </div>
                        <p class="mt-4 text-sm text-body" x-text="'“' + (tst.text || '') + '”'"></p>
                        <div class="mt-5 flex items-center gap-3">
                            <img src="{{ \App\Support\GyData::photoUrl('testi-' . $i, $i, 64, 64) }}" alt="" class="h-10 w-10 rounded-full object-cover" />
                            <div>
                                <p class="text-sm font-semibold text-heading" x-text="tst.name"></p>
                                <p class="text-xs text-muted" x-text="tst.role"></p>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- Hours & address --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 rounded-3xl border border-themed p-8 shadow-theme-sm surface-card lg:grid-cols-2">
            <div>
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.hours.title')"></h2>
                <ul class="mt-6 space-y-3 text-sm">
                    @foreach ([['weekdays', 'weekdaysHours'], ['saturday', 'saturdayHours'], ['sunday', 'sundayHours']] as $row)
                        <li class="flex items-center justify-between border-b border-themed pb-2 last:border-0">
                            <span class="text-body" x-text="$t('landing.hours.{{ $row[0] }}')"></span>
                            <span class="font-medium text-heading" x-text="$t('landing.hours.{{ $row[1] }}')"></span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 flex items-center gap-2 text-sm text-muted">
                    <x-icon name="map-pin" :size="16" /> <span x-text="$t('landing.hours.address')"></span>
                </p>
                <p class="mt-2 flex items-center gap-2 text-sm text-muted">
                    <x-icon name="phone" :size="16" /> <span x-text="$t('landing.hours.phone')"></span>
                </p>
            </div>
            <div class="flex flex-col justify-center rounded-2xl bg-brand-500 p-8 text-white">
                <h3 class="text-xl font-bold" x-text="$t('landing.cta.title')"></h3>
                <p class="mt-2 text-brand-100" x-text="$t('landing.cta.subtitle')"></p>
                <a href="{{ route('register') }}" class="mt-6 flex h-12 w-fit items-center gap-2 rounded-lg bg-white px-6 text-sm font-medium text-brand-600 transition hover:bg-brand-50">
                    <x-icon name="arrow-right" :size="18" /> <span x-text="$t('landing.cta.button')"></span>
                </a>
            </div>
        </div>
    </section>
</x-layout.marketing>
