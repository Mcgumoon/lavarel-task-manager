@php($statuses = ['Pending' => 'Pending', 'Completed' => 'Completed'])

<div class="form-group row">
  <label for="title" class="col-sm-3 col-form-label">Task Title <span class="text-danger">*</span></label>
  <div class="col-sm-9">
    <input type="text" 
           name="title" 
           id="title" 
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $task->title ?? '') }}" 
           required>
    @error('title')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

<div class="form-group row">
  <label for="description" class="col-sm-3 col-form-label">Task Description</label>
  <div class="col-sm-9">
    <textarea name="description" 
              id="description" 
              rows="4" 
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description ?? '') }}</textarea>
    @error('description')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

<div class="form-group row">
  <label for="status" class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
  <div class="col-sm-9">
    <select name="status" 
            id="status" 
            class="form-control @error('status') is-invalid @enderror" 
            required>
      @foreach($statuses as $value => $label)
        <option value="{{ $value }}" {{ old('status', $task->status ?? 'Pending') === $value ? 'selected' : '' }}>
          {{ $label }}
        </option>
      @endforeach
    </select>
    @error('status')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

<div class="form-group row">
  <div class="col-sm-9 offset-sm-3">
    <button type="submit" class="btn btn-primary">
      <i class="fas fa-save"></i> Save
    </button>
    <a href="{{ route('tasks.index') }}" class="btn btn-light">
      <i class="fas fa-times"></i> Cancel
    </a>
  </div>
</div>
