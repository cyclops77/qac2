<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Data Module</title>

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
            <div class="container mt-5 mb-5">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        Create Data Feature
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
            <form action="{{ route('featureaction.create') }}" method="POST" >
                @csrf
                <div class="mb-3">
                    <label class="form-label">Feature</label>
                    <select class="form-select test-data" name="feature_id" required>
                        @foreach ($data['feature'] as $item0 => $value0)
                        <optgroup label="{{$item0}}">
                            @foreach($value0 as $feature)
                            <option {{$value0 != 'x' ? ($data['feature_id'] == $feature->id ? 'selected' : '') : ''}} value="{{ $feature->id }}">{{ $feature->name }}</option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Feature Action Name</label>
                    <input type="text"  class="form-control" name="name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Feature Description</label>
                    <div id="desc" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="desc" id="descResult" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Manual Books</label>
                    <div id="manualBook" style="height:120px" class="bg-white"></div>
                    <input type="hidden" name="manualBook" id="manualBookResult" required>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        Save Data Module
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
(() => {

  // =========================
  // Register custom icon
  // =========================
  const icons = Quill.import('ui/icons');
  icons.ucwords = `
    <svg viewBox="0 0 18 18">
      <text x="2" y="14" font-size="12" font-weight="bold">Aa</text>
    </svg>
  `;

  // =========================
  // Ucwords function
  // =========================
  function ucwords(str) {
    return str.replace(/\b\w/g, c => c.toUpperCase());
  }

  function applyUcwords(quill) {
    const range = quill.getSelection();
    if (!range || range.length === 0) return;

    const text = quill.getText(range.index, range.length);
    const converted = ucwords(text);

    quill.deleteText(range.index, range.length);
    quill.insertText(range.index, converted);
    quill.setSelection(range.index, converted.length);
  }

  // =========================
  // Init all editors
  // =========================
  const editors = {};

  function initEditor(editorId, inputId) {
    const el = document.getElementById(editorId);
    if (!el) return;

    const quill = new Quill('#' + editorId, {
      theme: 'snow',
      modules: {
        toolbar: {
          container: [
            ['bold', 'italic'],
            [{ ucwords: true }]
          ],
          handlers: {
            ucwords() {
              applyUcwords(this.quill);
            }
          }
        },
        keyboard: {
          bindings: {
            ucwordsShortcut: {
              key: 'U',
              shiftKey: true,
              shortKey: true, // Cmd (Mac) / Ctrl (Windows)
              handler() {
                applyUcwords(quill);
                return false;
              }
            }
          }
        }
      }
    });

    editors[editorId] = { quill, inputId };
  }

  // Daftar editor di halaman ini
  initEditor('desc', 'descResult');
  initEditor('manualBook', 'manualBookResult');

  // =========================
  // Inject to hidden on submit
  // =========================
  const form = document.querySelector('form');
  if (form) {
    form.addEventListener('submit', function () {
      Object.values(editors).forEach(item => {
        const input = document.getElementById(item.inputId);
        if (input) input.value = item.quill.root.innerHTML;
      });
    });
  }

})();
</script>

</body>
</html>
