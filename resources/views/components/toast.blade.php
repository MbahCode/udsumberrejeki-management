@php
    $toastItems = [];

    if (session('success')) {
        $toastItems[] = ['type' => 'success', 'message' => session('success')];
    }
    if (session('error')) {
        $toastItems[] = ['type' => 'error', 'message' => session('error')];
    }
    if (session('info')) {
        $toastItems[] = ['type' => 'info', 'message' => session('info')];
    }

    $validationErrors = [];
    if (isset($errors) && method_exists($errors, 'getBags')) {
        foreach ($errors->getBags() as $bag) {
            foreach ($bag->all() as $message) {
                $validationErrors[] = $message;
            }
        }
    }

    if ($validationErrors !== []) {
        $firstError = $validationErrors[0];
        $remaining = count($validationErrors) - 1;
        $toastItems[] = [
            'type' => 'error',
            'message' => 'Periksa kembali input: '.$firstError.($remaining > 0 ? ' (+'.$remaining.' kesalahan lain)' : ''),
        ];
    }

    $toastStyles = [
        'success' => [
            'container' => 'border-green-200 bg-green-50 text-green-800',
            'icon' => 'bg-green-600',
            'iconName' => 'check',
        ],
        'error' => [
            'container' => 'border-red-200 bg-red-50 text-red-800',
            'icon' => 'bg-red-600',
            'iconName' => 'close',
        ],
        'info' => [
            'container' => 'border-brand-200 bg-brand-50 text-brand-800',
            'icon' => 'bg-brand-600',
            'iconName' => 'document',
        ],
    ];
@endphp

@if ($toastItems !== [])
    <div id="toast-region" data-toast-region class="pointer-events-none fixed right-4 top-4 z-[80] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2 print:hidden" aria-live="polite">
        @foreach ($toastItems as $toast)
            @php $style = $toastStyles[$toast['type']] ?? $toastStyles['info']; @endphp
            <div data-toast-item data-toast-type="{{ $toast['type'] }}" data-toast-timeout="{{ $toast['type'] === 'error' ? 7000 : 4500 }}"
                role="{{ $toast['type'] === 'error' ? 'alert' : 'status' }}"
                class="pointer-events-auto flex items-start gap-3 rounded-xl border px-4 py-3 text-sm shadow-lg backdrop-blur transition duration-300 {{ $style['container'] }}">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-white {{ $style['icon'] }}">
                    <x-icon :name="$style['iconName']" class="h-3 w-3" />
                </span>
                <p class="flex-1 font-medium">{{ $toast['message'] }}</p>
                <button type="button" data-toast-close class="-mr-1 mt-0.5 rounded p-0.5 opacity-60 transition hover:opacity-100" aria-label="Tutup notifikasi">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>
        @endforeach
    </div>
@endif
