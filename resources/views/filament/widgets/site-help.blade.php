<x-filament-widgets::widget>
    <x-filament::section heading="Live site" :description="$this->profileName() . ($this->isPublished() ? ' · published' : ' · offline (unpublished)')">
        <div class="flex flex-wrap gap-3 text-sm">
            <x-filament::button
                tag="a"
                href="{{ $this->siteUrl() }}"
                target="_blank"
                rel="noopener noreferrer"
                icon="heroicon-m-arrow-top-right-on-square"
            >
                Open homepage
            </x-filament::button>
        </div>
    </x-filament::section>

    <x-filament::section heading="Event video gallery" class="mt-4">
        <p class="text-sm text-gray-600 dark:text-gray-400">
            Clips on the public <strong>Event Gallery</strong> deck are <strong>not</strong> uploaded in Filament.
            Copy <code class="rounded bg-gray-100 px-1 dark:bg-gray-800">.mp4</code> /
            <code class="rounded bg-gray-100 px-1 dark:bg-gray-800">.webm</code> /
            <code class="rounded bg-gray-100 px-1 dark:bg-gray-800">.ogg</code> files to:
        </p>
        <p class="mt-2 font-mono text-xs text-gray-700 dark:text-gray-300">storage/app/public/videos/</p>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Use <strong>Gallery photos</strong> in the sidebar for still images only. Hero video is set under <strong>Site profile → Hero DJ frame</strong>.
        </p>
    </x-filament::section>
</x-filament-widgets::widget>
