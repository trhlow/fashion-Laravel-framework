<section id="reviews" class="scroll-mt-20 mt-12 border-t border-line py-8">
    <h2 class="mb-5 font-heading text-2xl font-bold">Đánh giá ({{ $reviews->total() }})</h2>
    @if ($canReview)
        <form method="POST" action="{{ route('reviews.store',$product) }}" class="mb-6 max-w-xl">
            @csrf
            <label>Đánh giá sản phẩm đã nhận
                <select class="field" name="rating">@foreach (range(5,1) as $n)<option value="{{ $n }}">{{ $n }} sao</option>@endforeach</select>
            </label>
            <textarea class="field my-3 h-24 py-3" name="comment" maxlength="1500" placeholder="Chia sẻ trải nghiệm của bạn" aria-label="Nhận xét"></textarea>
            <button class="btn">Gửi đánh giá</button>
        </form>
    @endif
    @forelse ($reviews as $review)
        <article class="mb-4 text-sm">
            <strong>{{ str_repeat('★',$review->rating) }} · Đã mua hàng</strong>
            <span class="text-muted">{{ $review->created_at->format('d/m/Y') }}</span>
            <p class="mt-2 wrap-anywhere">{{ $review->comment }}</p>
        </article>
    @empty
        <p class="text-sm text-muted">Chưa có đánh giá nào.</p>
    @endforelse
    {{ $reviews->links() }}
</section>
