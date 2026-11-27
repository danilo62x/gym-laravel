<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($modalities = \App\Support\GyData::modalities())

    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('modalitiesPage.title')"></h1>
            <p class="mx-auto mt-3 max-w-2xl text-muted" x-text="$t('modalitiesPage.subtitle')"></p>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($modalities as $m)
                <div class="flex flex-col items-center gap-3 rounded-2xl border border-themed p-5 text-center shadow-theme-sm surface-card">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl" style="background-color: {{ $m['color'] }}1f; color: {{ $m['color'] }}">
                        <x-icon name="{{ $m['icon'] }}" :size="24" />
                    </span>
                    <span class="text-sm font-semibold text-heading" x-text="$t('modalities.{{ $m['id'] }}')"></span>
                </div>
            @endforeach
        </div>

        <div class="mt-16">
            <h2 class="mb-5 text-xl font-bold text-heading" x-text="$t('modalitiesPage.scheduleTitle')"></h2>
            <x-gym.class-schedule-grid />
        </div>
    </div>
</x-layout.marketing>
