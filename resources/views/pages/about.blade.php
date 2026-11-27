<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($instructors = \App\Support\GyData::instructors())

    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('about.title')"></h1>
            <p class="mx-auto mt-3 max-w-2xl text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-2">
            <img src="https://images.unsplash.com/photo-1594737625785-a6cbdabd333c?w=720&h=480&fit=crop&q=70&auto=format" alt="" class="w-full rounded-3xl object-cover shadow-theme-lg" />
            <div class="flex flex-col justify-center">
                <h2 class="text-xl font-bold text-heading" x-text="$t('about.storyTitle')"></h2>
                <p class="mt-3 text-muted" x-text="$t('about.story')"></p>
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-themed p-5 surface-card">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="target" :size="20" />
                        </span>
                        <h3 class="mt-3 font-semibold text-heading" x-text="$t('about.missionTitle')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('about.mission')"></p>
                    </div>
                    <div class="rounded-2xl border border-themed p-5 surface-card">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15">
                            <x-icon name="trophy" :size="20" />
                        </span>
                        <h3 class="mt-3 font-semibold text-heading" x-text="$t('about.valuesTitle')"></h3>
                        <ul class="mt-2 space-y-1 text-sm text-muted" x-data="{ values: $tArray('about.values') }">
                            <template x-for="v in values" :key="v">
                                <li class="flex items-center gap-2">
                                    <x-icon name="check" :size="14" class="text-success-500" /> <span x-text="v"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-16">
            <div class="text-center">
                <h2 class="text-xl font-bold text-heading" x-text="$t('about.teamTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('about.teamSubtitle')"></p>
            </div>
            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($instructors as $i)
                    <div class="flex items-start gap-4 rounded-2xl border border-themed p-5 shadow-theme-sm surface-card">
                        <x-ui.avatar :src="$i['photo']" :name="$i['name']" size="lg" />
                        <div class="min-w-0">
                            <p class="font-semibold text-heading">{{ $i['name'] }}</p>
                            <p class="mt-0.5 flex items-center gap-1 text-xs text-warning-500">
                                <x-icon name="star" :size="13" class="fill-current" /> {{ $i['rating'] }}
                            </p>
                            <p class="mt-2 text-xs text-muted" x-text="$t('instructors.bios.{{ $i['bioKey'] }}')"></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.marketing>
