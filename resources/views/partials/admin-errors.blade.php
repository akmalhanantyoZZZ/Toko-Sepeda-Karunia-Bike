@if ($errors->any())
  <div class="admin-errors" role="alert">
    <p>Periksa kembali isian form:</p>
    <ul class="list-inside list-disc font-normal">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
