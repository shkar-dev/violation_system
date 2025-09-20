<div class="side-bar-container">
    <a class="sidebar-item " wire:navigate href="{{ route('test') }}">
        <i class="fa fa-house {{ Route::current()->getName() == 'test' ? 'sidebar-item-active' : '' }}"></i>
        <p>سەرەکی</p>
    </a>
    {{-- <a class="sidebar-item " wire:navigate href="{{ route('test1') }}">
        <i class="fa fa-users {{ Route::current()->getName() == 'test1' ? 'sidebar-item-active' : '' }}"></i>
        <p>ژمێرکارەکان</p>
    </a> --}}
    {{-- <a class="sidebar-item" wire:navigate href="{{ route('violation') }}">
        <i
            class="fa fa-triangle-exclamation {{ Route::current()->getName() == 'violation' ? 'sidebar-item-active' : '' }}"></i>
        <p>سەرپێچییەکان</p>
    </a> --}}
    {{-- <a class="sidebar-item">
        <i class="fa fa-lightbulb "></i>
        <p>تەقدیرەکان</p>
    </a> --}}
    {{-- <a class="sidebar-item">
        <i class="fa-solid fa-file-circle-exclamation"></i>
        <p>ڕاپۆرتەکان</p>
    </a> --}}
    <a class="sidebar-item " wire:navigate href="{{ route('dashboard.smartMeter') }}">
        <i
            class="fa fa-plug-circle-bolt {{ Route::current()->getName() == 'dashboard.smartMeter' ? 'sidebar-item-active' : '' }}"></i>
        <p>پێوەری زیرەک</p>
    </a>
    @if (Auth::user()->role_id == 1)
        <a class="sidebar-item " wire:navigate href="{{ route('dashboard.role') }}">
            <i
                class="fa fa-bars-progress {{ Route::current()->getName() == 'dashboard.role' ? 'sidebar-item-active' : '' }}"></i>
            <p>ڕۆڵەکان </p>
        </a>
        <a class="sidebar-item " wire:navigate href="{{ route('dashboard.appUsers') }}">
            <i
                class="fa fa-users {{ Route::current()->getName() == 'dashboard.appUsers' ? 'sidebar-item-active' : '' }}"></i>
            <p>بەکارهێنەر </p>
        </a>
    @endif
</div>
