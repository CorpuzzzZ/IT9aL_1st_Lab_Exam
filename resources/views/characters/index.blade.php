<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Character Dictionary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h4 class="mb-4">Character Dictionary</h4>

    <div class="card">
        <div class="card-body">

            {{-- SUCCESS ALERT --}}
            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- ERROR ALERT --}}
            @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Characters</h5>

                <a href="{{ route('characters.create') }}"
                   class="btn btn-dark btn-sm">
                    + Create Character
                </a>
            </div>

            @if ($characters->isEmpty())
                <p class="text-muted">No characters found.</p>
            @endif

            @foreach ($characters as $character)
            <div class="border rounded p-3 mb-3 bg-white">

                <div class="d-flex justify-content-between">

                    <div>
                        <h6 class="mb-1">{{ $character->name }}</h6>

                        <small class="text-muted">
                            {{ $character->description }}
                        </small><br>

                        <small class="text-muted">
                            {{ $character->category }}
                        </small>
                    </div>

                    <div class="dropdown">
                        <button
                            class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            data-bs-toggle="dropdown">
                            Actions
                        </button>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('characters.edit', $character->id) }}">
                                    Edit
                                </a>
                            </li>

                            <li>
                                <form method="POST"
                                      action="{{ route('characters.destroy', $character->id) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="dropdown-item text-danger"
                                            onclick="return confirm('Delete this character?')">
                                        Delete
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>

                </div>

            </div>
            @endforeach

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
setTimeout(function() {
    let alert = document.querySelector('.alert');
    if (alert) alert.remove();
}, 3000);
</script>

</body>
</html>