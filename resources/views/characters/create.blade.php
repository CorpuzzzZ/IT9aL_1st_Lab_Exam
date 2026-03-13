<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Character</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container py-5">

    <h3>Add Character</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            Please fix the errors below.
        </div>
    @endif

    <form method="POST" action="{{ route('characters.store') }}">
        @csrf

        {{-- NAME --}}
        <div class="mb-3">
            <label>Name</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
                required
            >

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- DESCRIPTION --}}
        <div class="mb-3">
            <label>Description</label>

            <input
                type="text"
                name="description"
                value="{{ old('description') }}"
                class="form-control @error('description') is-invalid @enderror"
                required
            >

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- CATEGORY --}}
        <div class="mb-3">
            <label>Category</label>

            <input
                type="text"
                name="category"
                value="{{ old('category') }}"
                class="form-control @error('category') is-invalid @enderror"
                required
            >

            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('characters.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

</body>
</html>