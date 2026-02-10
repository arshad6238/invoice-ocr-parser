<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Invoice Extractor - Upload</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 50px 40px;
        }
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: #667eea; font-size: 32px; margin-bottom: 10px; }
        .header p { color: #666; font-size: 16px; }
        .task-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .upload-area {
            border: 3px dashed #667eea;
            border-radius: 15px;
            padding: 50px 30px;
            text-align: center;
            cursor: pointer;
            background: #f8f9ff;
            margin-bottom: 30px;
            transition: all 0.3s;
        }
        .upload-area:hover { background: #f0f2ff; transform: scale(1.02); }
        .upload-icon { font-size: 64px; color: #667eea; margin-bottom: 20px; }
        .upload-text h3 { color: #333; font-size: 20px; margin-bottom: 10px; }
        .upload-text p { color: #666; font-size: 14px; }
        .file-input { display: none; }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn:hover { transform: translateY(-2px); }
        .selected-file {
            background: #e8f5e9;
            border: 2px solid #4caf50;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            display: none;
        }
        .selected-file.show { display: block; }
        .selected-file h4 { color: #2e7d32; margin-bottom: 10px; }
        .error {
            background: #ffebee;
            border: 2px solid #f44336;
            color: #c62828;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="task-badge">Task 1: Text Extraction</div>
            <h1>📄 Document Extractor</h1>
            <p>Upload PDF or image to extract text</p>
        </div>

        @if ($errors->any())
            <div class="error">⚠️ {{ $errors->first() }}</div>
        @endif

        <form action="{{ route('document.extract') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="upload-area" id="uploadArea">
                <div class="upload-icon">📁</div>
                <div class="upload-text">
                    <h3>Drop your file here</h3>
                    <p>or click to browse</p>
                    <p style="font-size: 12px; color: #999;">PDF, PNG, JPG (Max 10MB)</p>
                </div>
                <input type="file" name="document" id="fileInput" class="file-input" accept=".pdf,.png,.jpg,.jpeg" required>
            </div>

            <div class="selected-file" id="selectedFile">
                <h4>✓ File Selected</h4>
                <p><strong>Name:</strong> <span id="fileName"></span></p>
                <p><strong>Size:</strong> <span id="fileSize"></span></p>
            </div>

            <button type="submit" class="btn">Extract Text</button>
        </form>
    </div>

    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const selectedFile = document.getElementById('selectedFile');

        uploadArea.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('fileSize').textContent = (file.size / 1024).toFixed(2) + ' KB';
                selectedFile.classList.add('show');
            }
        });
    </script>
</body>
</html>
