@csrf

<x-form-input
    name="name"
    label="Course name"
    :value="$course->name ?? ''"
    :required="true"
/>

<div class="mb-3">
    <label for="description" class="form-label">
        Description <span class="text-danger">*</span>
    </label>

    <textarea
        id="description"
        name="description"
        rows="3"
        class="form-control @error('description') is-invalid @enderror"
        required
    >{{ old('description', $course->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="row">

    <div class="col-md-4">
        <x-form-input
            name="duration"
            label="Duration (weeks)"
            type="number"
            :value="$course->duration ?? ''"
            min="1"
            max="104"
            :required="true"
        />
    </div>

    <div class="col-md-4">
        <x-form-input
            name="fee"
            label="Fee"
            type="number"
            :value="$course->fee ?? ''"
            min="0"
            max="999999.99"
            step="0.01"
            :required="true"
        />
    </div>

    <div class="col-md-4 mb-3">

        <label for="difficulty" class="form-label">
            Difficulty <span class="text-danger">*</span>
        </label>

        <select
            id="difficulty"
            name="difficulty"
            class="form-select @error('difficulty') is-invalid @enderror"
            required
        >
            <option value="">-- Select --</option>

            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty ?? '') === $level)>
                    {{ $level }}
                </option>
            @endforeach

        </select>

        @error('difficulty')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>

<input type="hidden" name="is_active" value="0">

<div class="form-check mb-3">

    <input
        class="form-check-input"
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        @checked(old('is_active', $course->is_active ?? true))
    >

    <label class="form-check-label" for="is_active">
        Currently offered (active)
    </label>

</div>

<button type="submit" class="btn btn-primary">
    Save
</button>

<a href="{{ route('courses.index') }}"
   class="btn btn-secondary">
    Cancel
</a>