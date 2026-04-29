@extends('components.mylayouts.layout-default')

@section('title', 'Community Blog - ElderEaseTT')

@section('content')

<div class="ee-blog-hero">
    <div class="container">
        <div class="ee-blog-hero-content">
            <span class="ee-shop-badge">Community Blog</span>
            <h1>Caregiver Advice & Family Support</h1>
            <p>
                Share elderly care tips, hospice support advice, and helpful experiences with other families.
            </p>
        </div>
    </div>
</div>

<section class="ee-blog-section">
    <div class="container">

        <div class="ee-blog-toolbar">
            <div>
                <h2>Community Posts</h2>
                <p>Read advice and support posts shared by caregivers and families.</p>
            </div>

            @auth
                <a href="{{ route('blog.create') }}" class="btn btn-primary">
                    + Create Post
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Login to Post
                </a>
            @endauth
        </div>

        <form action="{{ route('blog.index') }}" method="GET" class="ee-blog-filter">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search care tips, hospice, mobility..."
                   value="{{ request('search') }}">

            <select name="category" class="form-control">
                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ route('blog.index') }}" class="ee-clear-filter">
                Clear
            </a>
        </form>

        <div class="row">
            @forelse($posts as $post)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="ee-blog-card">

                        <a href="{{ route('blog.show', $post->Post_ID) }}" class="ee-blog-image-wrap">
                            @if($post->Image_Path)
                                <img src="{{ asset('storage/' . $post->Image_Path) }}"
                                     alt="{{ $post->Title }}"
                                     class="ee-blog-image">
                            @else
                                <div class="ee-blog-placeholder">
                                    📝
                                </div>
                            @endif
                        </a>

                        <div class="ee-blog-card-body">
                            <span class="ee-blog-category">
                                {{ $post->Category }}
                            </span>

                            <h3>
                                <a href="{{ route('blog.show', $post->Post_ID) }}">
                                    {{ $post->Title }}
                                </a>
                            </h3>

                            <p>
                                {{ \Illuminate\Support\Str::limit($post->Content, 110) }}
                            </p>

                            <div class="ee-blog-meta">
                                <span>
                                    By {{ $post->Firstname ?? 'User' }}
                                </span>

                                <span>
                                    {{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}
                                </span>
                            </div>

                            <a href="{{ route('blog.show', $post->Post_ID) }}" class="ee-blog-read-link">
                                Read More
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="ee-empty-products">
                        <h3>No blog posts yet</h3>
                        <p>Be the first caregiver to share advice or support.</p>

                        @auth
                            <a href="{{ route('blog.create') }}" class="btn btn-primary">
                                Create First Post
                            </a>
                        @endauth
                    </div>
                </div>
            @endforelse
        </div>

        <div class="ee-pagination-wrap">
            {{ $posts->links() }}
        </div>

    </div>
</section>

@endsection
