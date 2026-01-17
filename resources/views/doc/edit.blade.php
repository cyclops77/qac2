<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Test Case</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
    <style>
        .select2-container .select2-selection--multiple {
            min-height: 38px;
        }
        #dropArea.dragover {
            background-color: #f1f5ff;
            border-color: #0d6efd;
        }
        small { color: #0d6efd; }
        .preview-img {
            position: relative;
            display: inline-block;
            margin-right: 10px;
        }
        .preview-img img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        .remove-btn {
            position: absolute;
            top: -6px;
            right: -6px;
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            line-height: 16px;
            cursor: pointer;
        }
        #previewContainer { gap: 10px; display: flex; flex-wrap: wrap; }
    </style>
</head>
<body class="bg-light">
@php
    $labeli = "<small><i><b>{$data['feature_action']->feature->name} - {$data['feature_action']->name}</b></i></small>";
@endphp

<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            Edit Test Case
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form 
                action="{{ route('doc.update', $testCase->id) }}" 
                method="POST" 
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Modul</label>
                    <input type="text" class="form-control" disabled value="{{$data['feature_action']->feature->module->name}}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Fitur</label>
                    <input type="text" class="form-control" disabled value="{{$data['feature_action']->feature->name}}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sub Fitur</label>
                    <input type="text" class="form-control" disabled value="{{$data['feature_action']->name}}">
                    <input type="hidden" name="feature_action_id" value="{{$data['feature_action']->id}}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Precondition {!! $labeli !!}</label>
                    <div id="preEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="precondition" id="preResult" required value="{{ old('precondition', $testCase->precondition) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Test Steps {!! $labeli !!}</label>
                    <div id="stepsEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="steps" id="stepsResult" required value="{{ old('steps', $testCase->steps) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Expected Result {!! $labeli !!}</label>
                    <div id="expectedEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="expected_result" id="expectedResult" required value="{{ old('expected_result', $testCase->expected_result) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Actual Result {!! $labeli !!}</label>
                    <div id="actualEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="actual_result" id="actualResult" value="{{ old('actual_result', $testCase->actual_result) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Test Data {!! $labeli !!}</label>
                    <textarea name="test_data" class="form-control" id="testData" rows="2" required>{{ old('test_data', $testCase->test_data) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Test Type {!! $labeli !!}</label>
                    <select class="form-select test-data" name="test_type[]" multiple required>
                        @foreach($data['test_type'] as $variable)
                            <option value="{{ $variable->name }}" 
                                @if(in_array($variable->name, $selectedTestTypes)) selected @endif>
                                {{ $variable->name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">Status {!! $labeli !!}</label>
                    <select name="status_id" class="form-select" required>
                        <option value="">-- Select Status --</option>
                        @foreach(["not test yet","done","error"] as $status)
                            <option value="{{ $status }}" @if($testCase->status === $status) selected @endif>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Evidence (Screenshot / Photo) {!! $labeli !!}</label>
                    <div id="dropArea" class="border border-2 border-dashed rounded p-4 text-center bg-white" style="cursor: pointer;">
                        <p class="mb-1 fw-semibold">Drag & Drop images here</p>
                        <small class="text-muted">or click to select multiple images</small>
                        <input type="file" id="imageInput" name="evidence[]" multiple accept="image/*" hidden>
                    </div>

                    <div id="previewContainer" class="d-flex flex-wrap mt-3">
                        @foreach($testCase->bugAttachments as $evidence)
                            <div class="preview-img">
                                <img src="{{ asset('storage/'.$evidence->path) }}">
                                <button type="button" class="remove-btn">&times;</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        Update Test Case
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    $('.test-data').select2({ placeholder: "Select test type", width: '100%', tags: true });
});
</script>

<script>
const dropArea = document.getElementById('dropArea');
const imageInput = document.getElementById('imageInput');
const previewContainer = document.getElementById('previewContainer');

let selectedFiles = [];

// Click to open file picker
dropArea.addEventListener('click', () => imageInput.click());

// Drag events
dropArea.addEventListener('dragover', (e) => { e.preventDefault(); dropArea.classList.add('dragover'); });
dropArea.addEventListener('dragleave', () => { dropArea.classList.remove('dragover'); });
dropArea.addEventListener('drop', (e) => { e.preventDefault(); dropArea.classList.remove('dragover'); handleFiles(e.dataTransfer.files); });

// Manual select
imageInput.addEventListener('change', (e) => handleFiles(e.target.files));

function handleFiles(files) {
    for (let file of files) {
        if (!file.type.startsWith('image/')) continue;
        selectedFiles.push(file);
        const reader = new FileReader();
        reader.onload = function (e) {
            const col = document.createElement('div');
            col.className = 'preview-img';
            col.innerHTML = `<img src="${e.target.result}"><button type="button" class="remove-btn">&times;</button>`;
            col.querySelector('.remove-btn').onclick = () => {
                const index = selectedFiles.indexOf(file); if (index > -1) selectedFiles.splice(index, 1); col.remove();
            };
            previewContainer.appendChild(col);
        };
        reader.readAsDataURL(file);
    }
    updateInputFiles();
}

function updateInputFiles() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => dataTransfer.items.add(file));
    imageInput.files = dataTransfer.files;
}
</script>

<script>
const editors = {};
function initEditor(editorId, inputId, content='') {
    const quill = new Quill('#' + editorId, { theme: 'snow', modules: { toolbar: [['bold','italic']] } });
    quill.root.innerHTML = content;
    editors[editorId] = { quill, inputId };
}
initEditor('preEditor', 'preResult', `{!! $testCase->precondition !!}`);
initEditor('stepsEditor', 'stepsResult', `{!! $testCase->steps !!}`);
initEditor('expectedEditor', 'expectedResult', `{!! $testCase->expected_result !!}`);
initEditor('actualEditor', 'actualResult', `{!! $testCase->actual_result !!}`);

document.querySelector('form').addEventListener('submit', function () {
    Object.values(editors).forEach(item => {
        document.getElementById(item.inputId).value = item.quill.root.innerHTML;
    });
});
</script>

</body>
</html>
