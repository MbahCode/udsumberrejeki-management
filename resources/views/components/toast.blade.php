@if (session('success') || session('error') || session('info'))
    <div id="app-toast" class="pointer-events-none fixed inset-x-0 top-4 z-[60] flex justify-center px-4 print:hidden">
        <div class="pointer-events-auto flex items-start gap-3 rounded-xl border px-4 py-3 text-sm shadow-lg backdrop-blur @if (session('success')) border-green-200 bg-green-50 text-green-800 @elseif (session('error')) border-red-200 bg-red-50 text-red-800 @else border-brand-200 bg-brand-50 text-brand-800 @endif">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full @if (session('success')) bg-green-600 @elseif (session('error')) bg-red-600 @else bg-brand-600 @endif text-white">
                @if (session('error'))
                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                @elseif (session('info'))
                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                @else
                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                @endif
            </span>
            <div class="flex-1 pt-0.5">
                <p class="font-medium">{{ session('success') ?? session('error') ?? session('info') }}</p>
            </div>
            <button type="button" data-toast-close class="mt-0.5 opacity-60 hover:opacity-100" aria-label="Tutup">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
            </button>
        </div>
    </div>
@endif
