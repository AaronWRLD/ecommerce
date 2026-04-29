@extends('components.mylayouts.layout-default')

@section('title', 'Edit Blog Post - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>Edit Community Post</h1>
        <p>Update your caregiver advice or support post</p>
    </div>
</div>

<section class="ee-blog-section">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="ee-blog-form-card">

                    <h2>Edit Blog Post</h2>
                    <p>Update your post details below.</p>

                    <form action="{{ route('blog.update', $post->Post_ID) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Post Title</label>
                            <input type="text"
                                   name="Title"
                                   class="form-control @error('Title') is-invalid @enderror"
                                   value="{{ old('Title', $post->Title) }}"
                                   required>

                            @error('Title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Category</label>
                            <select name="Category" class="form-control @error('Category') is-invalid @enderror" required>
                                @foreach(['Care Advice', 'Hospice Support', 'Mobility Tips', 'Medication Reminder', 'Family Support', 'Product Tips'] as $category)
                                    <option value="{{ $category }}" {{ old('Category', $post->Category) == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>

                            @error('Category')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Content</label>
                            <textarea name="Content"
                                      rows="8"
                                      class="form-control @error('Content') is-invalid @enderror"
                                      required>{{ old('Content', $post->Content) }}</textarea>

                            @error('Content')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        @if($post->Image_Path)
                            <div class="mb-3">
                                <label>Current Image</label>
                                <img src="{{ asset('storage/' . $post->Image_Path) }}"
                                     alt="{{ $post->Title }}"
                                     class="ee-blog-edit-image">
                            </div>
                        @endif

                        <div class="form-group">
                            <label>Change Image</label>
                            <input type="file"
                                   name="Image_Path"
                                   class="form-control @error('Image_Path') is-invalid @enderror"
                                   accept="image/*">

                            @error('Image_Path')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="ee-blog-form-actions">
                            <a href="{{ route('blog.show', $post->Post_ID) }}" class="ee-back-shop-btn">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Update Post
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</section>

@endsection
