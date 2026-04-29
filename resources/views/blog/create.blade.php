@extends('components.mylayouts.layout-default')

@section('title', 'Create Blog Post - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>Create Community Post</h1>
        <p>Share helpful advice with other caregivers and families</p>
    </div>
</div>

<section class="ee-blog-section">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="ee-blog-form-card">

                    <h2>New Blog Post</h2>
                    <p>Write a helpful care tip, experience, or recommendation.</p>

                    <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label>Post Title</label>
                            <input type="text"
                                   name="Title"
                                   class="form-control @error('Title') is-invalid @enderror"
                                   value="{{ old('Title') }}"
                                   required>

                            @error('Title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Category</label>
                            <select name="Category" class="form-control @error('Category') is-invalid @enderror" required>
                                <option value="Care Advice">Care Advice</option>
                                <option value="Hospice Support">Hospice Support</option>
                                <option value="Mobility Tips">Mobility Tips</option>
                                <option value="Medication Reminder">Medication Reminder</option>
                                <option value="Family Support">Family Support</option>
                                <option value="Product Tips">Product Tips</option>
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
                                      required>{{ old('Content') }}</textarea>

                            @error('Content')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Optional Image</label>
                            <input type="file"
                                   name="Image_Path"
                                   class="form-control @error('Image_Path') is-invalid @enderror"
                                   accept="image/*">

                            @error('Image_Path')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="ee-blog-form-actions">
                            <a href="{{ route('blog.index') }}" class="ee-back-shop-btn">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Publish Post
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</section>

@endsection
