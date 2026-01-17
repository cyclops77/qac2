<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Test Case</title>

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
        small {
            color: #0d6efd;
        }
        .preview-img {
            position: relative;
            display: inline-block;
        }

        .preview-img img {
            width: 100px;      /* width */
            height: 100px;    /* height */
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
        #previewContainer {
            gap: 10px;
        }
    </style>
</head>
<body class="bg-light">
            @php
            $labeli = "<small><i><b>{$data['feature_action']->feature->name} - {$data['feature_action']->name}</b></i></small>";
            @endphp
            <div class="container mt-5 mb-5">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        Create Test Case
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
                action="{{ route('doc.store') }}" 
                method="POST" 
                enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Modul</label>
                    <input type="text"  class="form-control" disabled value="{{$data['feature_action']->feature->module->name}}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Fitur</label>
                    <input type="text"  class="form-control" disabled value="{{$data['feature_action']->feature->name}}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Sub Fitur</label>
                    <input type="text"  class="form-control" disabled value="{{$data['feature_action']->name}}">
                    <input type="hidden" name="feature_action_id" value="{{$data['feature_action']->id}}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Precondition {!! $labeli !!}</label>
                    <div id="preEditor" style="height:120px" class="bg-white"></div>
                <input 
                        type="hidden" 
                        name="precondition" 
                        id="preResult" 
                        value="{{ $data['fills']->precondition ?? '' }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Test Steps {!! $labeli !!}</label>
                    <div id="stepsEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="steps" id="stepsResult" value="{{ $data['fills']->steps ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Expected Result {!! $labeli !!}</label>
                    <div id="expectedEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="expected_result" id="expectedResult" value="{{ $data['fills']->expected_result ?? '' }}"  required>
                </div>


                <div class="mb-3">
                    <label class="form-label">Actual Result {!! $labeli !!}</label>
                    <div id="actualEditor" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="actual_result" id="actualResult" value="{{ $data['fills']->actual_result ?? '' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Test Data {!! $labeli !!}</label>
                    <textarea name="test_data" class="form-control" id="testData" rows="2" required >{{ $data['fills']->test_data ?? '' }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Test Type {!! $labeli !!}</label>
                    <select class="form-select test-data" name="test_type[]" multiple required>
                        @foreach($data['test_type'] as $variable)
                            <option value="{{ $variable->name }}">{{ $variable->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status {!! $labeli !!}</label>
                    <select 
                        name="status_id"
                        class="form-select" 
                        required
                    >
                        <option value="">-- Select Status --</option>
                        @foreach([
                            "not test yet",
                            "done",
                            "error",
                        ] as $status)
                            <option value="{{ $status }}">
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Evidence (Screenshot / Photo) {!! $labeli !!}</label>

                    <div 
                        id="dropArea"
                        class="border border-2 border-dashed rounded p-4 text-center bg-white"
                        style="cursor: pointer;"
                    >
                        <p class="mb-1 fw-semibold">Drag & Drop images here</p>
                        <small class="text-muted">or click to select multiple images</small>

                        <input 
                            type="file" 
                            id="imageInput" 
                            name="evidence[]" 
                            multiple 
                            accept="image/*" 
                            hidden
                        >

                    </div>

                    <div id="previewContainer" class="d-flex flex-wrap mt-3"></div>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        Save Test Case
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
/* =======================
   SELECT2
======================= */
$(document).ready(function () {
    $('.test-data').select2({
        placeholder: "Select test data",
        width: '100%',
        tags: true
    });
});


/* =======================
   IMAGE UPLOAD PREVIEW
======================= */
const dropArea = document.getElementById('dropArea');
const imageInput = document.getElementById('imageInput');
const previewContainer = document.getElementById('previewContainer');

let selectedFiles = [];

dropArea.addEventListener('click', () => imageInput.click());

dropArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropArea.classList.add('dragover');
});

dropArea.addEventListener('dragleave', () => {
    dropArea.classList.remove('dragover');
});

dropArea.addEventListener('drop', (e) => {
    e.preventDefault();
    dropArea.classList.remove('dragover');
    handleFiles(e.dataTransfer.files);
});

imageInput.addEventListener('change', (e) => {
    handleFiles(e.target.files);
});

function handleFiles(files) {
    for (let file of files) {
        if (!file.type.startsWith('image/')) continue;

        selectedFiles.push(file);

        const reader = new FileReader();
        reader.onload = function (e) {
            const col = document.createElement('div');
            col.className = 'preview-img';
            col.innerHTML = `
                <img src="${e.target.result}">
                <button type="button" class="remove-btn">&times;</button>
            `;

            col.querySelector('.remove-btn').onclick = () => {
                const index = selectedFiles.indexOf(file);
                if (index > -1) selectedFiles.splice(index, 1);
                col.remove();
            };

            previewContainer.appendChild(col);
        };
        reader.readAsDataURL(file);
    }

    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => dataTransfer.items.add(file));
    imageInput.files = dataTransfer.files;
}


/* =======================
   QUILL EDITOR (FIXED)
======================= */
const editors = {};

function initEditor(editorId, inputId) {
    const quill = new Quill('#' + editorId, {
        theme: 'snow',
        modules: {
            toolbar: [['bold', 'italic']]
        }
    });

    const hiddenInput = document.getElementById(inputId);

    // preload value dari blade
    if (hiddenInput.value) {
        quill.root.innerHTML = hiddenInput.value;
    }

    // autosync setiap perubahan
    quill.on('text-change', function () {
        hiddenInput.value = quill.root.innerHTML;
    });

    editors[editorId] = quill;
}

// init semua quill
initEditor('preEditor', 'preResult');
initEditor('stepsEditor', 'stepsResult');
initEditor('expectedEditor', 'expectedResult');
initEditor('actualEditor', 'actualResult');


/* =======================
   TAB NAVIGATION (WORKING)
======================= */
function bindTab(quill, nextSelector) {
    quill.root.addEventListener('keydown', function (e) {
        if (e.key === 'Tab') {
            e.preventDefault();
            const next = document.querySelector(nextSelector);
            if (next) next.focus();
        }
    });
}

bindTab(editors.preEditor, '#stepsEditor .ql-editor');
bindTab(editors.stepsEditor, '#expectedEditor .ql-editor');
bindTab(editors.expectedEditor, '#actualEditor .ql-editor');
bindTab(editors.actualEditor, '#testData');

</script>


</body>
</html>
