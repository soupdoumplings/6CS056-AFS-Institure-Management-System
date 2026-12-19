@props(['eyebrow', 'title', 'description', 'actionLabel' => null, 'actionUrl' => null])

<section class="mb-8 flex flex-col gap-6 sm:mb-10 md:flex-row md:items-end md:justify-between">
    <div class="min-w-0">
        <p class="text-xs font-bold uppercase tracking-widest text-blue-700">{{ $eyebrow }}</p>
        <h1 class="mt-2 break-words font-serif text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">{{ $title }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">{{ $description }}</p>
    </div>
    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="inline-flex w-fit shrink-0 items-center rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">{{ $actionLabel }}</a>
    @endif
</section>
