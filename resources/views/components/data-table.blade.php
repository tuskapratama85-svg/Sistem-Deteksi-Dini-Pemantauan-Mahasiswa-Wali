@props(['pagination' => null])

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="ledger-table text-sm">
            @if (isset($head))
                <thead>
                    {{ $head }}
                </thead>
            @endif
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
    @if ($pagination && $pagination->hasPages())
        <div class="border-t border-slate-200 bg-paper-100 px-4 py-3">
            {{ $pagination->links() }}
        </div>
    @endif
</div>
