@extends('template.index')

@section('content')

<div class="modal fade" id="selectFeatureModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pilih Feature Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <label class="form-label">Feature Action</label>
        <select id="featureActionSelect" class="form-select">
          <option value="">-- Pilih Feature Action --</option>

          @foreach($features as $group => $items)
            <optgroup label="{{ $group }}">
              @foreach($items as $item)
                <option value="{{ $item->id }}">
                  {{ $item->name }}
                </option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="goCreateDoc()">Lanjut</button>
      </div>
    </div>
  </div>
</div>



<div class="card shadow-sm border-0">
    
    <!-- Header -->
    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
        <span>📄 Data Test Case</span>
        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#selectFeatureModal">
            <i class="fa-solid fa-plus me-1"></i> Create Test Case
        </button>
    </div>

    <div class="card-body">

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success small">
                {!! session('success') !!}
            </div>
        @endif

        <!-- Filter -->
        <form method="GET">
            <div class="row g-2 mb-4 p-3 bg-light rounded border">

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nama Modul / Fitur</label>
                    <input type="text" name="nama_modul" class="form-control form-control-sm"
                        placeholder="Cari nama..."
                        value="{{ request('nama_modul') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Nama Action</label>
                    <input type="text" name="actions" class="form-control form-control-sm"
                        placeholder="Cari actions..."
                        value="{{ request('actions') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kata Kunci</label>
                    <input type="text" name="keyword" class="form-control form-control-sm"
                        placeholder="Cari modul..."
                        value="{{ request('keyword') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="not test yet" {{ request('status') == 'not test yet' ? 'selected' : '' }}>{{ucfirst('not test yet')}}</option>
                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>{{ucfirst('done')}}</option>
                        <option value="error" {{ request('status') == 'error' ? 'selected' : '' }}>{{ucfirst('error')}}</option>
                    </select>
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button class="btn btn-sm btn-primary w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                </div>

            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th>Module</th>
                        <th>Feature</th>
                        <th>Actions</th>
                        <th>Precondition</th>
                        <th>Steps</th>
                        <th>Test Data</th>
                        <th>Result</th>
                        <th>Action</th>
                        <th>Actual Result</th>
                        <th class="text-center" width="120">Status</th>
                        <th class="text-center" width="120">#</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td class="text-center">{{ $data->firstItem() + $index }}</td>
                            <td>{{ $item->featureAction->feature->module->name }}</td>
                            <td style="font-size: 12px;">{{ $item->featureAction->feature->name }}</td>
                            <td style="font-size: 12px;">{{ $item->featureAction->name }}</td>
                            <td style="font-size: 12px;"><div class="clamp-3">{!! $item->steps !!}</div></td>
                            <td style="font-size: 12px;"><div class="clamp-3">{!! $item->precondition !!}</div></td>
                            <td style="font-size: 12px;"><div class="clamp-3">{!! $item->steps !!}</div></td>
                            <td style="font-size: 12px;"><div class="clamp-3">{!! $item->test_data !!}</div></td>
                            <td style="font-size: 12px;"><div class="clamp-3">{!! $item->expected_result !!}</div></td>
                            <td style="font-size: 12px;"><div class="clamp-3">{!! $item->actual_result !!}</div></td>                            
                            <td class="text-center">
                                <span class="badge 
                                    @if($item->status == 'done') bg-success
                                    @elseif($item->status == 'not test yet') bg-warning text-dark
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{route('doc.edit', ['id' => $item->id])}}" class="btn btn-sm btn-outline-primary">
                                    Ubah Data
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} dari {{ $data->total() }} data
            </div>
            <div>
                {{ $data->links() }}
            </div>
        </div>

    </div>
</div>
@endsection


@section('js')
<script>
function goCreateDoc() {
    const id = document.getElementById('featureActionSelect').value;

    if (!id) {
        alert('Silakan pilih Feature Action terlebih dahulu');
        return;
    }

    window.location.href = `/doc/create/${id}`;
}
</script>
@stop