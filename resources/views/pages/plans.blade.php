<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($plans = \App\Support\GyData::plans())
    @php($modalities = \App\Support\GyData::modalities())

    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('plansPage.title')"></h1>
            <p class="mx-auto mt-3 max-w-2xl text-muted" x-text="$t('plansPage.subtitle')"></p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($plans as $p)
                <x-gym.plan-card :plan="$p" :href="route('register')" />
            @endforeach
        </div>

        {{-- Comparison table --}}
        <div class="mt-16 overflow-x-auto rounded-2xl border border-themed surface-card">
            <h2 class="border-b border-themed px-5 py-4 text-base font-semibold text-heading" x-text="$t('plansPage.compareTitle')"></h2>
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="border-b border-themed text-muted">
                        <th class="px-5 py-3 font-medium" x-text="$t('plansPage.includedModalities')"></th>
                        @foreach ($plans as $p)
                            <th class="px-5 py-3 text-center font-semibold text-heading">
                                {{ $p['name'] }}
                                <span class="block text-xs font-normal text-muted"><span x-text="$currency({{ $p['monthly'] }})"></span><span x-text="$t('common.perMonth')"></span></span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modalities as $m)
                        <tr class="border-b border-themed last:border-0">
                            <td class="px-5 py-3 font-medium text-body" x-text="$t('modalities.{{ $m['id'] }}')"></td>
                            @foreach ($plans as $p)
                                <td class="px-5 py-3 text-center">
                                    @if (in_array($m['id'], $p['modalities'], true))
                                        <x-icon name="check" :size="16" class="mx-auto text-success-500" :strokeWidth="2.5" />
                                    @else
                                        <x-icon name="minus" :size="16" class="mx-auto text-gray-300 dark:text-gray-600" />
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout.marketing>
