@csrf

<x-form-input
    name="name"
    label="Full name"
    :value="$student->name ?? ''"
    :required="true"
/>

<x-form-input
    name="email"
    label="Email"
    type="email"
    :value="$student->email ?? ''"
    :required="true"
/>

<x-form-input
    name="phone"
    label="Phone"
    type="tel"
    :value="$student->phone ?? ''"
    :required="true"
/>

<div class="mb-3">
    <label for="address" class="form-label">
        Address <span class="text-danger">*</span>
    </label>

    <textarea
        id="address"
        name="address"
        rows="2"
        class="form-control @error('address') is-invalid @enderror"
        required
    >{{ old('address', $student->address ?? '') }}</textarea>

    @error('address')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<x-form-input
    name="date_of_birth"
    label="Date of birth"
    type="date"
    :value="isset($student) ? ($student->date_of_birth?->format('Y-m-d') ?? '') : ''"
    :required="true"
/>

<button type="submit" class="btn btn-primary">
    Save
</button>

<a href="{{ route('students.index') }}"
   class="btn btn-secondary">
    Cancel
</a>