<form method="POST" action="{{ $category->exists?route('kategori.update',$category):route('kategori.store') }}">@csrf @if($category->exists)@method('PUT')@endif
<div class="mb-3"><label class="form-label">Nama kategori</label><input class="form-control" name="name" value="{{ old('name',$category->name) }}" required></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description">{{ old('description',$category->description) }}</textarea></div>
<button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="{{ route('kategori.index') }}">Batal</a></form>
