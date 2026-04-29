@extends('components.mylayouts.layout-default')

@section('title', $post->Title . ' - ElderEaseTT Blog')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>{{ $post->Title }}</h1>
        <p>{{ $post->Category }}</p>
    </div>
</div>

<section class="ee-blog-section">
    <div class="container">

        <div class="row">

            <div class="col-lg-8 mb-4">
                <div class="ee-blog-post-card">

                    @if($post->Image_Path)
                        <img src="{{ asset('storage/' . $post->Image_Path) }}"
                             alt="{{ $post->Title }}"
                             class="ee-blog-post-image">
                    @endif

                    <div class="ee-blog-post-meta">
                        <span>By {{ $post->Firstname ?? 'User' }}</span>
                        <span>{{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}</span>
                        <span>{{ $post->Views }} views</span>
                    </div>

                    <div class="ee-blog-post-content">
                        {!! nl2br(e($post->Content)) !!}
                    </div>

                    @auth
                        @if(Auth::user()->User_ID == $post->User_ID)
                            <div class="ee-blog-owner-actions">
                                <a href="{{ route('blog.edit', $post->Post_ID) }}" class="btn btn-primary">
                                    Edit Post
                                </a>

                                <form action="{{ route('blog.destroy', $post->Post_ID) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this blog post?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="ee-blog-delete-btn">
                                        Delete Post
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth

                </div>

                <div class="ee-blog-comments-card mt-4">
                    <h2>Comments</h2>

                    @auth
                        <form action="{{ route('blog.comment.store', $post->Post_ID) }}" method="POST" class="ee-comment-form">
                            @csrf

                            <textarea name="Comment"
                                      class="form-control @error('Comment') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Share your thoughts or advice..."
                                      required>{{ old('Comment') }}</textarea>

                            @error('Comment')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror

                            <button type="submit" class="btn btn-primary mt-3">
                                Add Comment
                            </button>
                        </form>
                    @else
                        <p>
                            <a href="{{ route('login') }}">Login</a> to comment on this post.
                        </p>
                    @endauth

                    <div class="ee-comments-list">
                        @forelse($comments as $comment)
                            <div class="ee-comment-item">
                                <div>
                                    <h5>{{ $comment->Firstname ?? 'User' }}</h5>
                                    <small>{{ \Carbon\Carbon::parse($comment->created_at)->format('d M Y, h:i A') }}</small>
                                    <p>{{ $comment->Comment }}</p>
                                </div>

                                @auth
                                    @if(Auth::user()->User_ID == $comment->User_ID)
                                        <form action="{{ route('blog.comment.destroy', $comment->Comment_ID) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this comment?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="ee-comment-delete">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        @empty
                            <p class="text-muted mt-3">No comments yet. Be the first to comment.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ee-blog-sidebar">
                    <h3>Post Details</h3>

                    <div class="ee-blog-sidebar-line">
                        <span>Category</span>
                        <strong>{{ $post->Category }}</strong>
                    </div>

                    <div class="ee-blog-sidebar-line">
                        <span>Author</span>
                        <strong>{{ $post->Firstname ?? 'User' }}</strong>
                    </div>

                    <div class="ee-blog-sidebar-line">
                        <span>Views</span>
                        <strong>{{ $post->Views }}</strong>
                    </div>

                    <a href="{{ route('blog.index') }}" class="btn btn-primary btn-block mt-4">
                        Back to Blog
                    </a>
                </div>

                @if($relatedPosts->count() > 0)
                    <div class="ee-blog-sidebar mt-4">
                        <h3>Related Posts</h3>

                        @foreach($relatedPosts as $related)
                            <a href="{{ route('blog.show', $related->Post_ID) }}" class="ee-related-blog-link">
                                <strong>{{ $related->Title }}</strong>
                                <span>{{ $related->Category }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>
</section>

@endsection
