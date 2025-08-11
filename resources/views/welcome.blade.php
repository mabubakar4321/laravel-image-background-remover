<!DOCTYPE html>
<html>
<head>
    <title>AI Background Remover</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #fff;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 24px;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="file"] {
            display: none;
        }

        .file-label {
            display: inline-block;
            padding: 10px 20px;
            background: #6c63ff;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .file-label:hover {
            background: #574bff;
        }

        button {
            padding: 10px 20px;
            background: #ff6f61;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #e65a50;
        }

        .result img {
            max-width: 100%;
            border-radius: 10px;
            margin-top: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .download-btn {
            display: inline-block;
            padding: 8px 15px;
            background: #34c759;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 10px;
            transition: background 0.3s;
        }

        .download-btn:hover {
            background: #28a745;
        }

        .error {
            color: #ffdddd;
            background: rgba(255, 0, 0, 0.2);
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>AI Image Background Remover</h2>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <form action="{{ route('remove.bg') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label class="file-label">
            Select Image
            <input type="file" name="image" required>
        </label>
        <br>
        <button type="submit">Remove Background</button>
    </form>

    @if(session('resultImage'))
        <div class="result">
            <h3>Result:</h3>
            <img src="{{ asset(session('resultImage')) }}" alt="Background Removed">
            <br>
            <a class="download-btn" href="{{ asset(session('resultImage')) }}" download>Download</a>
        </div>
    @endif
</div>

</body>
</html>
