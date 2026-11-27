<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="studentsPage()">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('students.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('students.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()" class="flex h-10 shrink-0 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('students.new')"></span>
            </button>
        </div>

        {{-- Filters --}}
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="relative w-full max-w-xs">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input :value="$store.gym.studentFilters.query" @input="$store.gym.setStudentFilters({ query: $event.target.value }); page = 1"
                    :placeholder="$t('common.search')"
                    class="focus-ring h-10 w-full rounded-lg border border-themed bg-card-bg py-2 pr-3 pl-9 text-sm text-body surface-card" />
            </div>
            <select :value="$store.gym.studentFilters.status" @change="$store.gym.setStudentFilters({ status: $event.target.value }); page = 1"
                class="h-10 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body focus-ring surface-card">
                <option value="" x-text="$t('students.filters.allStatuses')"></option>
                <template x-for="s in ['ativo','inadimplente','inativo']" :key="s"><option :value="s" x-text="$t('studentStatus.' + s)"></option></template>
            </select>
            <select :value="$store.gym.studentFilters.planId" @change="$store.gym.setStudentFilters({ planId: $event.target.value }); page = 1"
                class="h-10 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body focus-ring surface-card">
                <option value="" x-text="$t('students.filters.allPlans')"></option>
                <template x-for="p in $store.gym.plans" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
            </select>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.plan')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.status')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.frequency')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.goal')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="s in paged" :key="s.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <button type="button" @click="openDrawer(s)" class="flex items-center gap-3 text-left">
                                        <img :src="s.photo" :alt="s.name" class="h-9 w-9 rounded-full object-cover" />
                                        <div>
                                            <p class="font-medium text-heading hover:text-brand-600" x-text="s.name"></p>
                                            <p class="text-xs text-muted" x-text="s.email"></p>
                                        </div>
                                    </button>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$store.gym.planName(s.planId)"></td>
                                <td class="px-5 py-3"><x-gym.status-pill status="s.status" /></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 text-body">
                                        <x-icon name="flame" :size="14" class="text-warning-500" /> <span x-text="s.frequency"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$t('goals.' + s.goal)"></td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end gap-1">
                                        <button type="button" @click="openEdit(s)" :aria-label="$t('common.edit')" class="rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                        <button type="button" @click="$store.gym.removeStudent(s.id); $store.ui.notifySuccess($t('students.removed'))" :aria-label="$t('common.delete')" class="rounded-md p-1.5 text-muted hover:bg-error-50 hover:text-error-600 dark:hover:bg-error-500/10"><x-icon name="trash" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.next')"></button>
            </div>
        </div>

        {{-- Create/Edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-2xl rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('students.editTitle') : $t('students.newTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submit()">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.name')"></label>
                            <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.email')"></label>
                            <input type="email" x-model="form.email" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.phone')"></label>
                            <input x-model="form.phone" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.birthDate')"></label>
                            <input type="date" x-model="form.birthDate" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.plan')"></label>
                            <select x-model="form.planId" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="p in $store.gym.plans" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.status')"></label>
                            <select x-model="form.status" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="s in ['ativo','inadimplente','inativo']" :key="s"><option :value="s" x-text="$t('studentStatus.' + s)"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.goal')"></label>
                            <select x-model="form.goal" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="g in ['emagrecimento','hipertrofia','condicionamento','saude','forca']" :key="g"><option :value="g" x-text="$t('goals.' + g)"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('students.form.dueDay')"></label>
                            <input type="number" min="1" max="28" x-model="form.dueDay" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-themed pt-4">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Student drawer --}}
        <div x-show="drawer" x-cloak class="fixed inset-0 z-[80] flex justify-end bg-gray-900/60 backdrop-blur-sm" @click="$event.target === $el && (drawer = null)" @keydown.escape.window="drawer = null">
            <div class="surface-card flex h-full w-full max-w-md flex-col border-l shadow-theme-xl" x-show="drawer" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
                <template x-if="drawer">
                    <div class="flex h-full flex-col">
                        <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                            <h3 class="text-base font-semibold text-heading" x-text="$t('drawer.profile')"></h3>
                            <button type="button" :aria-label="$t('common.close')" @click="drawer = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                        </header>

                        <div class="flex items-center gap-4 border-b border-themed px-5 py-5">
                            <img :src="drawer.photo" :alt="drawer.name" class="h-16 w-16 rounded-full object-cover" />
                            <div class="min-w-0">
                                <p class="truncate text-lg font-bold text-heading" x-text="drawer.name"></p>
                                <p class="mt-0.5 text-xs text-muted" x-text="$t('drawer.member', { date: $date(drawer.enrolledAt) })"></p>
                                <div class="mt-2"><x-gym.status-pill status="drawer.status" /></div>
                            </div>
                        </div>

                        {{-- Drawer tabs --}}
                        <div class="flex gap-1 border-b border-themed px-5 pt-3">
                            <template x-for="(tb, i) in [['drawer.tabOverview','user'],['drawer.tabWorkout','dumbbell'],['drawer.tabFrequency','flame'],['drawer.tabFinance','dollar']]" :key="i">
                                <button type="button" @click="tab = i"
                                    class="flex items-center gap-1.5 border-b-2 px-3 py-2 text-sm font-medium transition"
                                    :class="tab === i ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                                    <span x-text="$t(tb[0])"></span>
                                </button>
                            </template>
                        </div>

                        <div class="flex-1 overflow-y-auto px-5 py-5">
                            {{-- Overview --}}
                            <div x-show="tab === 0" class="space-y-4">
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-themed p-3">
                                        <span class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="target" :size="14" /> <span x-text="$t('drawer.goal')"></span></span>
                                        <p class="mt-1 text-sm font-semibold text-heading" x-text="$t('goals.' + drawer.goal)"></p>
                                    </div>
                                    <div class="rounded-xl border border-themed p-3">
                                        <span class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="award" :size="14" /> <span x-text="$t('drawer.plan')"></span></span>
                                        <p class="mt-1 text-sm font-semibold text-heading" x-text="$store.gym.planName(drawer.planId)"></p>
                                    </div>
                                    <div class="rounded-xl border border-themed p-3">
                                        <span class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="calendar" :size="14" /> <span x-text="$t('drawer.dueDay')"></span></span>
                                        <p class="mt-1 text-sm font-semibold text-heading" x-text="$t('dashboard.dueOn', { day: drawer.dueDay })"></p>
                                    </div>
                                    <div class="rounded-xl border border-themed p-3">
                                        <span class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="flame" :size="14" /> <span x-text="$t('drawer.frequency')"></span></span>
                                        <p class="mt-1 text-sm font-semibold text-heading" x-text="drawer.frequency"></p>
                                    </div>
                                </div>
                                <div class="rounded-xl border border-themed p-3 text-sm">
                                    <p class="flex items-center gap-2 text-muted"><x-icon name="mail" :size="15" /> <span x-text="drawer.email"></span></p>
                                    <p class="mt-1.5 flex items-center gap-2 text-muted"><x-icon name="phone" :size="15" /> <span x-text="drawer.phone"></span></p>
                                </div>
                            </div>

                            {{-- Workout --}}
                            <div x-show="tab === 1" x-data="{ get workout() { return $store.gym.workouts.find(w => w.id === drawer.workoutId) || null; } }">
                                <template x-if="workout">
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between">
                                            <h4 class="font-semibold text-heading" x-text="workout.name"></h4>
                                            <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="$t('workoutLevel.' + workout.level)"></span>
                                        </div>
                                        <ul class="divide-y divide-themed rounded-xl border border-themed">
                                            <template x-for="ex in workout.exercises" :key="ex.name">
                                                <li class="flex items-center justify-between px-3 py-2.5 text-sm">
                                                    <span class="text-body" x-text="ex.name"></span>
                                                    <span class="text-xs text-muted" x-text="ex.sets + ' × ' + ex.reps"></span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>
                                <template x-if="!workout">
                                    <div class="space-y-3 text-center">
                                        <p class="py-6 text-sm text-muted" x-text="$t('drawer.noWorkout')"></p>
                                        <select class="focus-ring h-10 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body surface-card"
                                            @change="if ($event.target.value) { $store.gym.assignWorkout(drawer.id, Number($event.target.value)); $store.ui.notifySuccess($t('workouts.assigned')); }">
                                            <option value="" x-text="$t('drawer.assignWorkout')"></option>
                                            <template x-for="w in $store.gym.workouts" :key="w.id"><option :value="w.id" x-text="w.name"></option></template>
                                        </select>
                                    </div>
                                </template>
                            </div>

                            {{-- Frequency --}}
                            <div x-show="tab === 2" x-data="{ get checks() { return $store.gym.checkins.filter(c => c.studentId === drawer.id).sort((a,b) => +new Date(b.at) - +new Date(a.at)).slice(0, 8); } }">
                                <template x-if="checks.length === 0"><p class="py-6 text-center text-sm text-muted" x-text="$t('drawer.noCheckinsStudent')"></p></template>
                                <ul class="divide-y divide-themed" x-show="checks.length > 0">
                                    <template x-for="c in checks" :key="c.id">
                                        <li class="flex items-center justify-between py-2.5 text-sm">
                                            <span class="flex items-center gap-2 text-body"><x-icon name="scan" :size="15" class="text-brand-500" /> <span x-text="$date(c.at)"></span></span>
                                            <span class="text-xs text-muted" x-text="window.gyHelpers.formatTime(c.at)"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            {{-- Finance --}}
                            <div x-show="tab === 3" x-data="{ get pays() { return window.gyHelpers.paymentsForStudent($store.gym.payments, drawer.id); } }">
                                <ul class="divide-y divide-themed">
                                    <template x-for="p in pays" :key="p.id">
                                        <li class="flex items-center justify-between py-2.5 text-sm">
                                            <div>
                                                <p class="text-body" x-text="p.competence"></p>
                                                <p class="text-xs text-muted" x-text="$currency(p.amount)"></p>
                                            </div>
                                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                                :class="({
                                                    pago: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
                                                    pendente: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
                                                    atrasado: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
                                                })[p.status]" x-text="$t('paymentStatus.' + p.status)"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function studentsPage() {
                return {
                    page: 1, pageSize: 10,
                    modalOpen: false, editing: null, form: {}, errors: {},
                    drawer: null, tab: 0,

                    get filtered() {
                        return window.gyHelpers.filterStudents($store.gym.students, $store.gym.studentFilters);
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return window.gyHelpers.paginate(this.filtered, p, this.pageSize);
                    },
                    openDrawer(s) { this.drawer = s; this.tab = 0; },
                    openCreate() {
                        this.editing = null;
                        this.form = { name: '', email: '', phone: '', planId: $store.gym.plans[0]?.id ?? 1, status: 'ativo', goal: 'hipertrofia', dueDay: 5, birthDate: '2000-01-01' };
                        this.errors = {};
                        this.modalOpen = true;
                    },
                    openEdit(s) {
                        this.editing = s;
                        this.form = { name: s.name, email: s.email, phone: s.phone, planId: s.planId, status: s.status, goal: s.goal, dueDay: s.dueDay, birthDate: s.birthDate };
                        this.errors = {};
                        this.modalOpen = true;
                    },
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = true;
                        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = true;
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        const payload = { ...this.form, planId: Number(this.form.planId), dueDay: Number(this.form.dueDay) };
                        if (this.editing) {
                            $store.gym.updateStudent(this.editing.id, payload);
                            $store.ui.notifySuccess($t('students.updated'));
                        } else {
                            $store.gym.addStudent({ ...payload, enrolledAt: new Date().toISOString().slice(0, 10) });
                            $store.ui.notifySuccess($t('students.added'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
