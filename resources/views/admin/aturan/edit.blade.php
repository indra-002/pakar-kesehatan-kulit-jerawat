@extends('layouts.admin')
@section('page-title', 'Edit Basis Aturan')

@section('content')
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i> Edit Data Basis Aturan</div>
    <div class="card-body">
        <form action="{{ route('admin.aturan.update', $aturan) }}" method="POST" onsubmit="return validateForm()">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Hama & Penyakit</label>
                <select class="form-select" name="penyakit_id" required>
                    <option value="">-- Pilih Penyakit --</option>
                    @foreach($penyakits as $p)
                        <option value="{{ $p->id }}" {{ $aturan->penyakit_id == $p->id ? 'selected' : '' }}>
                            {{ $p->kode }} - {{ $p->nmpenyakit }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Gejala:</label>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th width="70">Kode</th>
                                <th>Nama Gejala</th>
                                <th width="60" class="text-center">Pilih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($gejalas as $i => $g)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $g->kode }}</td>
                                <td>{{ $g->nmgejala }}</td>
                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input" name="gejala_ids[]" value="{{ $g->id }}"
                                        {{ in_array($g->id, $selectedGejalas) ? 'checked' : '' }}>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.aturan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Batal</a>
        </form>
    </div>
</div>

<script>
function validateForm() {
    var checkboxes = document.querySelectorAll('input[name="gejala_ids[]"]:checked');
    if (checkboxes.length === 0) {
        alert('Pilih setidaknya satu gejala!');
        return false;
    }
    return true;
}
</script>
@endsection
