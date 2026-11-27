<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="workoutsPage()">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('workouts.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('workouts.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()" class="flex h-10 shrink-0 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('workouts.new')"></span>
            </button>
        </div>

        {{-- Cards --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="w in $store.gym.workouts" :key="w.id">
                <div class="flex flex-col rounded-2xl border border-themed p-5 shadow-theme-sm surface-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="dumbbell" :size="22" /></span>
                            <div>
                                <h3 class="font-semibold text-heading" x-text="w.name"></h3>
                                <p class="text-xs text-muted" x-text="$t('goals.' + w.focus)"></p>
                            </div>
                        </div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                            :class="({ iniciante: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500', intermediario: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500', avancado: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' })[w.level]"
                            x-text="$t('workoutLevel.' + w.level)"></span>
                    </div>
                    <div class="mt-4 flex items-center gap-4 text-xs text-muted">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="list" :size="14" /> <span x-text="w.exercises.length + ' ' + $t('workouts.exercises')"></span></span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="layers" :size="14" /> <span x-text="w.split"></span></span>
                    </div>
                    <ul class="mt-4 flex-1 space-y-1.5 text-sm">
                        <template x-for="ex in w.exercises.slice(0, 3)" :key="ex.name">
                            <li class="flex items-center justify-between text-body">
                                <span class="truncate" x-text="ex.name"></span>
                                <span class="shrink-0 text-xs text-muted" x-text="ex.sets + '×' + ex.reps"></span>
                            </li>
                        </template>
                        <template x-if="w.exercises.length > 3">
                            <li class="text-xs text-muted" x-text="'+' + (w.exercises.length - 3) + ' ' + $t('workouts.exercises')"></li>
                        </template>
                    </ul>
                    <div class="mt-5 flex gap-2">
                        <button type="button" @click="viewing = w" class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="eye" :size="15" /> <span x-text="$t('workouts.viewExercises')"></span>
                        </button>
                        <button type="button" @click="openAssign(w)" class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="user" :size="15" /> <span x-text="$t('workouts.assignTo')"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Create modal --}}
        <div x-show="createOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="createOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="createOpen = false"></div>
            <div class="surface-card relative w-full max-w-2xl rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('workouts.new')"></h3>
                    <button type="button" @click="createOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submitCreate()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('workouts.form.name')"></label>
                        <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="error ? 'border-error-500' : 'border-themed'" />
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('workouts.form.focus')"></label>
                            <select x-model="form.focus" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="g in ['emagrecimento','hipertrofia','condicionamento','saude','forca']" :key="g"><option :value="g" x-text="$t('goals.' + g)"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('workouts.form.level')"></label>
                            <select x-model="form.level" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="l in ['iniciante','intermediario','avancado']" :key="l"><option :value="l" x-text="$t('workoutLevel.' + l)"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('workouts.form.split')"></label>
                            <input x-model="form.split" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-themed pt-4">
                        <button type="button" @click="createOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.create')"></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- View exercises modal --}}
        <div x-show="viewing" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="viewing = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="viewing = null"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-heading" x-text="viewing?.name"></h3>
                        <p class="text-sm text-muted" x-text="$t('workouts.exerciseList')"></p>
                    </div>
                    <button type="button" @click="viewing = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <template x-if="viewing">
                    <ul class="divide-y divide-themed rounded-xl border border-themed">
                        <template x-for="ex in viewing.exercises" :key="ex.name">
                            <li class="flex items-center justify-between px-4 py-3 text-sm">
                                <span class="text-body" x-text="ex.name"></span>
                                <span class="flex items-center gap-3 text-xs text-muted">
                                    <span x-text="ex.sets + ' ' + $t('workouts.sets')"></span>
                                    <span x-text="ex.reps + ' ' + $t('workouts.reps')"></span>
                                    <span class="hidden sm:inline" x-text="$t('workouts.rest', { sec: ex.rest })"></span>
                                </span>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>
        </div>

        {{-- Assign modal --}}
        <div x-show="assigning" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="assigning = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="assigning = null"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-1 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('workouts.assignTo')"></h3>
                    <button type="button" @click="assigning = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <p class="mb-4 text-sm text-muted" x-text="assigning?.name"></p>
                <select x-model="assignTo" class="focus-ring h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body surface-card">
                    <template x-for="s in $store.gym.students" :key="s.id"><option :value="s.id" x-text="s.name"></option></template>
                </select>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="assigning = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="$store.gym.assignWorkout(Number(assignTo), assigning.id); $store.ui.notifySuccess($t('workouts.assigned')); assigning = null" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function workoutsPage() {
                return {
                    createOpen: false, viewing: null, assigning: null, assignTo: 1, error: false,
                    form: { name: '', focus: 'hipertrofia', level: 'intermediario', split: 'A' },
                    openCreate() { this.form = { name: '', focus: 'hipertrofia', level: 'intermediario', split: 'A' }; this.error = false; this.createOpen = true; },
                    openAssign(w) { this.assigning = w; this.assignTo = $store.gym.students[0]?.id ?? 1; },
                    submitCreate() {
                        if (!this.form.name.trim()) { this.error = true; return; }
                        $store.gym.addWorkout({
                            name: this.form.name, focus: this.form.focus, level: this.form.level, split: this.form.split,
                            exercises: [
                                { name: 'Agachamento livre', sets: 4, reps: '10-12', rest: 90 },
                                { name: 'Supino reto', sets: 4, reps: '10', rest: 90 },
                                { name: 'Remada curvada', sets: 3, reps: '12', rest: 60 },
                            ],
                        });
                        $store.ui.notifySuccess($t('workouts.added'));
                        this.createOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
