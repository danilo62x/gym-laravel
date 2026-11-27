@props([
    'selectable' => false,
])
{{-- Weekly schedule grid: time slots (rows) × weekdays (Mon–Sat, columns) with
     class blocks colored per modality + occupancy bar. Reads $store.gym.classes.
     When selectable, clicking a block dispatches `class-selected` with the class.
     Mirrors gym/react ClassScheduleGrid. --}}
<div x-data="{
        weekdays: [1, 2, 3, 4, 5, 6],
        get slots() { return window.gyHelpers.classTimeSlots($store.gym.classes); },
        get byCell() {
            const map = {};
            for (const c of $store.gym.classes) map[`${c.weekday}-${c.start}`] = c;
            return map;
        },
        occ(c) { return window.gyHelpers.classOccupancy(c); },
        full(c) { return c.enrolled >= c.capacity; },
    }"
    class="overflow-x-auto rounded-2xl border border-themed surface-card">
    <div class="min-w-[760px]">
        {{-- header row --}}
        <div class="grid border-b border-themed bg-gray-50 text-xs font-semibold text-muted dark:bg-white/5"
            :style="`grid-template-columns: 72px repeat(${weekdays.length}, 1fr)`">
            <div class="px-3 py-3"></div>
            <template x-for="d in weekdays" :key="d">
                <div class="px-3 py-3 text-center" x-text="$tArray('weekdays.short')[d]"></div>
            </template>
        </div>

        {{-- body rows --}}
        <template x-for="slot in slots" :key="slot">
            <div class="grid border-b border-themed last:border-0"
                :style="`grid-template-columns: 72px repeat(${weekdays.length}, 1fr)`">
                <div class="flex items-center justify-center border-r border-themed px-2 py-3 text-xs font-medium text-muted" x-text="slot"></div>
                <template x-for="d in weekdays" :key="d">
                    <div>
                        <template x-if="!byCell[`${d}-${slot}`]">
                            <div class="h-full border-r border-themed last:border-0"></div>
                        </template>
                        <template x-if="byCell[`${d}-${slot}`]">
                            <{{ $selectable ? 'button' : 'div' }}
                                @if ($selectable) type="button" @click="$dispatch('class-selected', byCell[`${d}-${slot}`])" @endif
                                x-data="{ cls: byCell[`${d}-${slot}`], mod: $store.gym.modalityById(byCell[`${d}-${slot}`].modality) }"
                                class="group m-1.5 flex w-[calc(100%-0.75rem)] flex-col gap-1 rounded-lg border-l-4 p-2 text-left transition {{ $selectable ? 'hover:shadow-theme-sm cursor-pointer' : '' }}"
                                :style="`border-left-color: ${mod?.color}; background-color: ${mod?.color}14`">
                                <span class="text-xs font-semibold text-heading" x-text="$t('modalities.' + cls.modality)"></span>
                                <span class="truncate text-[11px] text-muted" x-text="$store.gym.instructorName(cls.instructorId)"></span>
                                <div class="mt-1 h-1 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                    <span class="block h-full rounded-full"
                                        :style="`width: ${occ(cls)}%; background-color: ${full(cls) ? 'var(--color-error-500)' : mod?.color}`"></span>
                                </div>
                                <span class="text-[10px]" :class="full(cls) ? 'text-error-500' : 'text-muted'"
                                    x-text="cls.enrolled + '/' + cls.capacity"></span>
                            </{{ $selectable ? 'button' : 'div' }}>
                        </template>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>
