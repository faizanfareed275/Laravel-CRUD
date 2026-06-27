<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Create New Post</h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('posts.store') }}" method="POST">
                        @csrf    
                        <div class="mb-3">
                            <label class="form-label" name="title">Post Title</label>

                            <input
                                type="text"
                                class="form-control"
                                name="title"    
                                placeholder="Enter post title">
                        </div>

                        <div class="mb-3">

                            <label class="form-label" name="description">Description</label>

                            <textarea
                                class="form-control"
                                name="description"
                                rows="6"
                                placeholder="Enter post description"></textarea>

                        </div>

                        <button
                            class="btn btn-primary">
                            Save Post
                        </button>

                        <a
                            href="#"
                            class="btn btn-secondary">
                            Back
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>