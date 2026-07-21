<li class="dd-item dd3-item" data-mid="{{ $item['mid'] }}" data-id="{{ $item['id'] }}">
    <div class="dd-handle dd3-handle">Drag</div>
    <div class="dd3-content">{{ getMenuItemName($item['mid']) }}</div>
    <button class="jTrashNestable" type="button"><i class="fa fa-trash"></i></button>

    @if (!empty($item['children']))
        <ol class="dd-list">
            @foreach ($item['children'] as $child)
                @include('admin.components.menuItem', ['item' => $child])
            @endforeach
        </ol>
    @endif
</li>