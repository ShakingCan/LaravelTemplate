{{-- asset() follows the host the page is served from, so it keeps working if APP_URL is not set correctly. --}}
<div class="id-preview">
    <figure><img src="{{ asset('storage/' . $design->front_path) }}" alt="Front of {{ $design->label }}"><figcaption class="muted">Front</figcaption></figure>
    <figure><img src="{{ asset('storage/' . $design->back_path) }}" alt="Back of {{ $design->label }}"><figcaption class="muted">Back</figcaption></figure>
</div>
