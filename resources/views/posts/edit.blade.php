<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <!-- Page Heading -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Edit Post</h2>

                <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                    Back to Posts
                </a>

            </div>

            <!-- Edit Form Card -->
            <div class="card shadow">

                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Update Post</h4>
                </div>

                <div class="card-body">

                    <form action ="{{route('posts.update', $post->id)}}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-3">

                            <label class="form-label">
                                Post Title
                            </label>

                            <input
                            name="title"
                                type="text"
                                class="form-control"
                                placeholder="Enter post title"
                                value="{{ $post->title }}">

                        </div>

                        <!-- Description -->
                        <div class="mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                            name="description"
                                class="form-control"
                                rows="6"
                                placeholder="Enter post description">{{ $post->description }}</textarea>

                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-warning">
                                Update Post
                            </button>

                            <button
                                type="reset"
                                class="btn btn-outline-secondary">
                                Reset
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>