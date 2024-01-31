
<div class="side-bar-container" >
    <a class="sidebar-item " wire:navigate  href="{{route('test')}}" >
        <i class="fa fa-house {{ (Route::current()->getName() == 'test') ? 'sidebar-item-active' : '' }}"></i>
        <p>سەرەکی</p>
    </a>
    <a class="sidebar-item "  wire:navigate  href="{{route('test1')}}" >
        <i class="fa fa-users {{ (Route::current()->getName() == 'test1') ? 'sidebar-item-active' : '' }}"></i>
        <p>ژمێرکارەکان</p>
    </a>
    <a class="sidebar-item" wire:navigate  href="{{route('violation')}}">
        <i class="fa fa-triangle-exclamation {{ (Route::current()->getName() == 'violation') ? 'sidebar-item-active' : '' }}"></i>
        <p>سەرپێچییەکان</p>
    </a>
    <a class="sidebar-item" >
        <i class="fa fa-lightbulb "></i>
        <p>تەقدیرەکان</p>
    </a>
    <a class="sidebar-item" >
        <i class="fa-solid fa-file-circle-exclamation"></i>
        <p>ڕاپۆرتەکان</p>
    </a>
</div>
