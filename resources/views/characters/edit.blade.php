<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Character</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container py-5">

    <h3>Edit Character</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            Please fix the errors below.
        </div>
    @endif

    <form method="POST"
          action="{{ route('characters.update', $character->id) }}">
        @csrf
        @method('PUT')

        
        <div class="mb-3">
            <label>Name</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $character->name) }}"
                class="form-control @error('name') is-invalid @enderror"
                required
            >

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label>Power</label>

            <input
                type="text"
                name="description"
                value="{{ old('description', $character->description) }}"
                class="form-control @error('description') is-invalid @enderror"
                required
            >

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="mb-3">
            <label>Universe</label>

            <input
                type="text"
                name="category"
                value="{{ old('category', $character->category) }}"
                class="form-control @error('category') is-invalid @enderror"
                required
            >

            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('characters.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

</body>
</html>