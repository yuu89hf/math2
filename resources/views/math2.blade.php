<x-layout.app title="Math2 - Visual Math Division & BGM">
    <!-- Header Component -->
    <x-header />

    <!-- Mobile Navigation Tabs Component -->
    <x-mobile-tabs />

    <!-- Main Viewport Area -->
    <main class="grid grid-cols-1 lg:grid-cols-12 gap-3 sm:gap-6 flex-1 h-full min-h-0 overflow-hidden">
        <!-- Control Panel & Input Component -->
        <x-math.control-panel />

        <!-- Visual Canvas Component -->
        <x-math.visual-canvas />
    </main>

    <!-- Modals & Drawers -->
    <x-slot:drawers>
        <x-modal.victory />
        <x-drawer.account />
        <x-drawer.statistics />
    </x-slot:drawers>
</x-layout.app>
