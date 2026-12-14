@props(['pagination' => null])

<div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            @if (isset($head))
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    {{ $head }}
                </thead>
            @endif
            <tbody class="divide-y divide-slate-100 bg-white">
                {{ $slot }}
            </tbody>
        </table>
    </div>
    @if ($pagination && $pagination->hasPages())
        <div class="border-t border-slate-200 bg-slate-50/70 px-4 py-3">
            {{ $pagination->links() }}
        </div>
    @endif
</div>
