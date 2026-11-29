@props([
    'action',
    'message' => 'Are you sure you want to delete this record?'
])

<form action="{{ $action }}"
      method="POST"
      class="d-inline"
      onsubmit="return confirm(this.dataset.message);"
      data-message="{{ $message }}">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger btn-sm">
        Delete
    </button>

</form>