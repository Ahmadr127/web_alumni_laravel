<ul class="pl-6 mt-2 space-y-2 border-l border-gray-200">
    @foreach ($childs as $child)
        <li class="flex items-center space-x-2">
            <i class="{{ $menu->icon }}"></i>
            <span>{{ $child->title }}</span>
            @if (count($child->childs))
                @include('menu.ul_menu', ['childs' => $child->childs])
            @endif
        </li>
    @endforeach
</ul>
