@extends('template.index')
@section('content')
<div class="card shadow-sm">
    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
        <span>Data Module</span>
        <a href="{{ route('module.create') }}" class="btn btn-sm btn-success">
            <i class="fa-solid fa-plus me-1"></i> Create Data Modul
        </a>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-info">{!! session('success') !!}</div>
        @endif
        <table class="table table-sm table-bordered">
            <thead>
                <th>No</th>
                <th>Name</th>
                <th>Desc</th>
                <th>Action</th>
            </thead>
            <tbody>
                @foreach($data as $num => $data)
                <tr>
                    <td>{{$num+1}}</td>
                    <td>{{$data->name}}</td>
                    <td>{!! $data->desc !!}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="#" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="{{route('feature.create', ['module_id' => $data->id ])}}" class="btn btn-sm btn-warning" title="Manage">
                                <i class="fa-solid fa-gear"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-danger" title="Hapus"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop
