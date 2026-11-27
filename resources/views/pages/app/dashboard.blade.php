<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get m() { return window.gyHelpers.computeMetrics($store.gym.students, $store.gym.checkins, $store.gym.payments); },
        get due() { return window.gyHelpers.dueSoon($store.gym.students, 7).slice(0, 5); },
        get birthdays() { return window.gyHelpers.birthdaysSoon($store.gym.students, 30).slice(0, 5); },
        get recentCheckins() { return window.gyHelpers.todayCheckins($store.gym.checkins).slice(0, 6); },
        student(id) { return $store.gym.students.find(s => s.id === id); },
    }">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-gym.kpi-card titleKey="dashboard.kpis.activeStudents" value="m.activeStudents" icon="users" accent="brand" trend="up" trendValue="6%" />
            <x-gym.kpi-card titleKey="dashboard.kpis.checkinsToday" value="m.checkinsToday" icon="scan" accent="info" trend="up" trendValue="12%" />
            <x-gym.kpi-card titleKey="dashboard.kpis.revenue" value="$currency(m.revenue)" icon="dollar" accent="success" trend="up" trendValue="9%" />
            <x-gym.kpi-card titleKey="dashboard.kpis.retention" value="m.retention + '%'" icon="heart-pulse" accent="warning" />
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.frequencyTitle')"></h3>
                <div class="mt-4" x-data="frequencyChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.modalitiesTitle')"></h3>
                <div class="mt-4" x-data="modalitiesChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Due soon / birthdays / recent check-ins --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            {{-- Due soon --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.dueSoonTitle')"></h3>
                    <a href="{{ route('app.finance') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="due.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noDueSoon')"></p></template>
                <ul class="mt-4 divide-y divide-themed" x-show="due.length > 0">
                    <template x-for="d in due" :key="d.student.id">
                        <li class="flex items-center gap-3 py-3">
                            <img :src="d.student.photo" :alt="d.student.name" class="h-9 w-9 rounded-full object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="d.student.name"></p>
                                <p class="text-xs text-muted" x-text="$t('dashboard.dueOn', { day: d.student.dueDay })"></p>
                            </div>
                            <x-icon name="calendar" :size="16" class="text-warning-500" />
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Birthdays --}}
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.birthdaysTitle')"></h3>
                <template x-if="birthdays.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noBirthdays')"></p></template>
                <ul class="mt-4 divide-y divide-themed" x-show="birthdays.length > 0">
                    <template x-for="b in birthdays" :key="b.student.id">
                        <li class="flex items-center gap-3 py-3">
                            <img :src="b.student.photo" :alt="b.student.name" class="h-9 w-9 rounded-full object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="b.student.name"></p>
                                <p class="text-xs text-muted" x-text="$date(b.date.toISOString())"></p>
                            </div>
                            <x-icon name="cake" :size="16" class="text-brand-500" />
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Recent check-ins --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentCheckins')"></h3>
                    <a href="{{ route('app.checkin') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="recentCheckins.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noCheckins')"></p></template>
                <ul class="mt-4 divide-y divide-themed" x-show="recentCheckins.length > 0">
                    <template x-for="c in recentCheckins" :key="c.id">
                        <li class="flex items-center gap-3 py-3" x-data="{ stu: student(c.studentId) }">
                            <template x-if="stu">
                                <span class="contents">
                                    <img :src="stu.photo" :alt="stu.name" class="h-9 w-9 rounded-full object-cover" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="stu.name"></p>
                                        <p class="truncate text-xs text-muted" x-text="$store.gym.planName(stu.planId)"></p>
                                    </div>
                                    <span class="shrink-0 text-xs text-muted" x-text="$t('checkin.at', { time: window.gyHelpers.formatTime(c.at) })"></span>
                                </span>
                            </template>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function frequencyChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const freq = window.gyHelpers.frequencySeries(Alpine.store('gym').checkins, 14);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            xaxis: { categories: freq.categories },
                            series: [{ name: $t('dashboard.frequencyLegend'), data: freq.data }],
                        });
                        this.chart.render();
                    },
                };
            }

            function modalitiesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const popular = window.gyHelpers.popularModalities(Alpine.store('gym').classes).slice(0, 6);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            labels: popular.map(p => $t('modalities.' + p.modality)),
                            colors: ['#465fff', '#f04438', '#f79009', '#12b76a', '#0ba5ec', '#7592ff'],
                            legend: { ...base.legend, position: 'bottom' },
                            dataLabels: { enabled: true },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            series: popular.map(p => p.enrolled),
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
