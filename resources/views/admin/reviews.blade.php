<x-layouts.app :admin="true" title="Đánh giá">
    <div class="site-container space-y-5 py-8">
        <h1 class="font-heading text-3xl font-bold">Đánh giá sản phẩm</h1>
        @forelse ($reviews as $review)
            <article class="panel space-y-3">
                <h2 class="font-bold">{{ $review->product->name }} · {{ $review->rating }}/5</h2>
                <p class="wrap-anywhere">{{ $review->comment }}</p>
                <form method="POST" action="{{ route('admin.reviews.update',$review) }}">
                    @csrf @method('PATCH')
                    <button class="btn" name="approved" value="{{ $review->is_approved ? 0 : 1 }}">{{ $review->is_approved ? 'Ẩn đánh giá' : 'Duyệt hiển thị' }}</button>
                </form>
            </article>
        @empty
            <p>Chưa có đánh giá nào.</p>
        @endforelse
        {{ $reviews->links() }}
    </div>
</x-layouts.app>
