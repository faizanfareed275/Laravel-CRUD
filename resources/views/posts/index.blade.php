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
        
                @foreach ($posts as $post)
                    <tr>

                        <td>{{$post->id}}</td>

                        <td>{{$post->title}}</td>

                        <td>
                            {{$post->description}}
                        </td>

                        <td>

                            <button class="btn btn-warning btn-sm">
                                Edit
                            </button>

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>