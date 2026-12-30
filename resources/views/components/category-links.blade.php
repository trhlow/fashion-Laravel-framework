@foreach (collect([$group])->concat($group->children) as $item)
    <a class="block py-2 font-normal text-muted hover:text-brand" href="{{ route('products.index',['category'=>$item->slug]) }}">{{ $loop->first ? 'Xem tất cả' : $item->name }}</a>
@endforeach
