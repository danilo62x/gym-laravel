@props([
    'status' => 'ativo',
])
{{-- Member status pill: ativo / inadimplente / inativo. $status is an Alpine
     expression (e.g. "s.status" or "'ativo'"). Mirrors gym/react StatusPill. --}}
<span x-data="{ st: {{ $status }} }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="({
        ativo: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
        inadimplente: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
        inativo: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
    })[st]">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="({ ativo: 'bg-success-500', inadimplente: 'bg-warning-500', inativo: 'bg-gray-400' })[st]"></span>
    <span x-text="$t('studentStatus.' + st)"></span>
</span>
