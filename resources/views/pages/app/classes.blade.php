<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="classesPage()" @class-selected.window="openDetail($event.detail)">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('classes.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('classes.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()" class="flex h-10 shrink-0 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('classes.new')"></span>
            </button>
        </div>

        <x-gym.class-schedule-grid :selectable="true" />

        {{-- Create modal --}}
        <div x-show="createOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="createOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="createOpen = false"></div>
            <div class="surface-card relative w-full max-w-2xl rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('classes.new')"></h3>
                    <button type="button" @click="createOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submitCreate()">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.modality')"></label>
                            <select x-model="form.modality" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="m in $store.gym.modalities" :key="m.id"><option :value="m.id" x-text="$t('modalities.' + m.id)"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.instructor')"></label>
                            <select x-model="form.instructorId" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="i in $store.gym.instructors" :key="i.id"><option :value="i.id" x-text="i.name"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.weekday')"></label>
                            <select x-model="form.weekday" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="d in [1,2,3,4,5,6,0]" :key="d"><option :value="d" x-text="$tArray('weekdays.long')[d]"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.start')"></label>
                            <input type="time" x-model="form.start" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.duration')"></label>
                            <input type="number" min="15" step="5" x-model="form.duration" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.capacity')"></label>
                            <input type="number" min="1" x-model="form.capacity" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5 sm:col-span-2">
                            <label class="block text-sm font-medium text-heading" x-text="$t('classes.form.room')"></label>
                            <input x-model="form.room" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-themed pt-4">
                        <button type="button" @click="createOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.create')"></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Detail modal --}}
        <div x-show="selectedId" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="selectedId = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selectedId = null"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition x-data="{
                    get cls() { return $store.gym.classes.find(c => c.id === selectedId) || null; },
                    get mod() { return this.cls ? $store.gym.modalityById(this.cls.modality) : null; },
                    get instructor() { return this.cls ? $store.gym.instructors.find(i => i.id === this.cls.instructorId) : null; },
                }">
                <template x-if="cls">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl" :style="`background-color: ${mod?.color}1f; color: ${mod?.color}`">
                                    <template x-if="mod?.icon === 'dumbbell'"><x-icon name="dumbbell" :size="24" /></template>
                                    <template x-if="mod?.icon === 'flame'"><x-icon name="flame" :size="24" /></template>
                                    <template x-if="mod?.icon === 'heart-pulse'"><x-icon name="heart-pulse" :size="24" /></template>
                                    <template x-if="mod?.icon === 'target'"><x-icon name="target" :size="24" /></template>
                                    <template x-if="mod?.icon === 'activity'"><x-icon name="activity" :size="24" /></template>
                                </span>
                                <div>
                                    <h3 class="text-lg font-bold text-heading" x-text="$t('modalities.' + cls.modality)"></h3>
                                    <p class="text-sm text-muted" x-text="$tArray('weekdays.long')[cls.weekday] + ' · ' + cls.start + ' · ' + cls.duration + $t('common.min')"></p>
                                </div>
                            </div>
                            <button type="button" @click="selectedId = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('classes.instructor')"></p>
                                <p class="mt-1 font-medium text-heading" x-text="instructor?.name"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('classes.room')"></p>
                                <p class="mt-1 font-medium text-heading" x-text="cls.room"></p>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="text-muted" x-text="$t('classes.occupancy', { enrolled: cls.enrolled, capacity: cls.capacity })"></span>
                                <template x-if="cls.enrolled >= cls.capacity">
                                    <span class="inline-flex items-center rounded-full bg-error-50 px-2.5 py-1 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500" x-text="$t('modalitiesPage.full')"></span>
                                </template>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                <span class="block h-full rounded-full" :style="`width: ${window.gyHelpers.classOccupancy(cls)}%; background-color: ${cls.enrolled >= cls.capacity ? 'var(--color-error-500)' : mod?.color}`"></span>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button type="button" @click="$store.gym.cancelClass(cls.id); $store.ui.notify($t('classes.canceled'), 'info')" class="flex h-10 flex-1 items-center justify-center rounded-lg border border-themed text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('classes.cancel')"></button>
                            <button type="button" @click="$store.gym.bookClass(cls.id) ? $store.ui.notify($t('classes.booked'), 'success') : $store.ui.notify($t('classes.full'), 'warning')" class="flex h-10 flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-500 text-sm font-medium text-white hover:bg-brand-600">
                                <x-icon name="plus" :size="16" /> <span x-text="$t('classes.book')"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function classesPage() {
                return {
                    createOpen: false, selectedId: null,
                    form: { modality: 'musculacao', instructorId: 1, weekday: 1, start: '07:00', duration: 60, capacity: 20, room: 'Sala 1' },
                    openCreate() {
                        this.form = { modality: 'musculacao', instructorId: $store.gym.instructors[0]?.id ?? 1, weekday: 1, start: '07:00', duration: 60, capacity: 20, room: 'Sala 1' };
                        this.createOpen = true;
                    },
                    openDetail(cls) { this.selectedId = cls.id; },
                    submitCreate() {
                        $store.gym.addClass({
                            modality: this.form.modality,
                            instructorId: Number(this.form.instructorId),
                            weekday: Number(this.form.weekday),
                            start: this.form.start,
                            duration: Number(this.form.duration),
                            capacity: Number(this.form.capacity),
                            room: this.form.room,
                        });
                        $store.ui.notifySuccess($t('classes.added'));
                        this.createOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
