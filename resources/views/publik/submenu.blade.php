@foreach ($childs as $child)
    <div class="relative group">
        @if ($child->jenis == 'Internal')
            <a href="{{ url($child->link) }}" class="{{ $class }}">
                {{ $child->title }}
            </a>
        @else
            <a href="{{ $child->link }}" class="{{ $class }}">
                {{ $child->title }}
            </a>
        @endif

        @if (count($child->childs))
            <div class="lg:absolute lg:left-full lg:top-0 lg:ml-1 mt-2 lg:mt-0">
                @include('publik.submenu', ['childs' => $child->childs, 'class' => $class])
            </div>
        @endif
    </div>
@endforeach
