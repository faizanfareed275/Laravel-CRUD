<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>All Posts</h2>

        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            Create New Post
        </a>

    </div>

    <!-- Posts Table -->
    <div class="card shadow">

        <div class="card-body">

      @if (session('success'))

    <div class="alert alert-success alert-dismissible fade show" role="alert">

        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

@endif
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th width="10%">ID</th>
                        <th width="25%">Title</th>
                        <th>Description</th>
                        <th width="20%">Actions</th>
                    </tr>

                </thead>

                <tbody>
        
                @forelse ($posts as $post)
                    <tr>

                        <td>{{$post->id}}</td>

                        <td>{{$post->title}}</td>

                        <td>
                            {{$post->description}}
                        </td>

                        <td>

                            <a class="btn btn-warning btn-sm" href="{{ route('posts.edit', $post->id) }}">
                                Edit
                            </a>

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="text-center">No posts available.</td>
                    </tr>
                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>