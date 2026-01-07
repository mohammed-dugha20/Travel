<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Welcome Banner --}}
        <div
            class="relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-8 shadow-2xl">
            <div class="absolute right-0 top-0 -mr-10 -mt-10 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 h-40 w-40 rounded-full bg-white/10"></div>

            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white">
                            Welcome back, {{ auth()->user()->name }}!
                        </h1>
                        <p class="mt-2 text-lg text-blue-100">
                            Here's what's happening with your Captin Trip today.
                        </p>
                        <p class="mt-1 text-sm text-blue-200">
                            {{ now()->format('l, F j, Y') }}
                        </p>
                    </div>
                    <div class="hidden lg:block">
                        <svg class="h-32 w-32 text-white/20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Widgets --}}
        @if ($this->hasHeaderWidgets())
            <x-filament-widgets::widgets :columns="$this->getHeaderWidgetsColumns()" :data="
                        [
                    ...(method_exists($this, 'getWidgetData') ? $this->getWidgetData() : []),
                ]
                    " :widgets="$this->getVisibleHeaderWidgets()" />
        @endif

        <x-filament-widgets::widgets :columns="$this->getColumns()" :data="
                [
            ...(method_exists($this, 'getWidgetData') ? $this->getWidgetData() : []),
        ]
            " :widgets="$this->getVisibleWidgets()" />

        @if ($this->hasFooterWidgets())
            <x-filament-widgets::widgets :columns="$this->getFooterWidgetsColumns()" :data="
                        [
                    ...(method_exists($this, 'getWidgetData') ? $this->getWidgetData() : []),
                ]
                    " :widgets="$this->getVisibleFooterWidgets()" />
        @endif
    </div>
</x-filament-panels::page>