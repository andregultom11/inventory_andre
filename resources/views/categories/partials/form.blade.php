<!-- resources/views/categories/partials/form.blade.php -->
<div class="form-group mb-3">
    <label for="name" class="form-label">Category Name *</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" 
        id="name" name="name" value="{{ isset($category) ? $category->name : old('name') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" 
        id="description" name="description" rows="3">{{ isset($category) ? $category->description : old('description') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>