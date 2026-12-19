@php($errorBag = $errors->getBag($bag ?? 'default'))
@if ($errorBag->isNotEmpty())
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
        <p class="mb-1 font-medium">Terdapat kesalahan pada input:</p>
        <ul class="list-inside list-disc space-y-0.5 text-sm">
            @foreach ($errorBag->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
