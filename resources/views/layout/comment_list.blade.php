@foreach ($comments as $comment)

<div class="comment" data-id="{{ $comment->id }}">

    <img src="{{ asset('public/user/default/images/noavatar.jpg') }}" alt="avatar" class="img-avatar">

    <strong>{{ $comment->user_name }} ({{ $comment->created_at->format('d/m/Y H:i') }})</strong>
    <div class="rating-display" style="margin-top: 5px;">
        @for ($i = 1; $i <= 5; $i++) @if ($i <=$comment->rating)
            <span style="color: #ffca08;">★</span> 
            @else
            <span style="color: #ccc;">★</span>
            @endif
            @endfor
    </div>

    <p>{{ $comment->content }}</p>

    <p>
        <small class="{{ $comment->status == 'Hoạt động' ? 'status-approved' : 'status-pending' }}">
            {{ $comment->status == 'Hoạt động' ? 'Đã Duyệt' : 'Đang Chờ Duyệt' }}
        </small>
    </p>
    @if ($comment->image)
    <img src="{{ asset( $comment->image) }}" alt="Ảnh bình luận" style="max-width: 70px;">
    @endif
</div>

@endforeach



@if ($comments->hasMorePages())

<button id="loadMoreComments" data-next-page="{{ $comments->nextPageUrl() }}">Xem thêm bình luận</button>

@endif