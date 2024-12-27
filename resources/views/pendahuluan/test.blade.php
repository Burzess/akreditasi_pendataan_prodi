<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form dengan CKEditor</title>
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
</head>
<body>
    <h1>Form Input</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <form action="{{route('pendahuluan.store')}}" method="POST">
        @csrf
        <textarea name="content1" id="editor1" rows="10" cols="80"></textarea>
        <textarea name="content2" id="editor2" rows="10" cols="80"></textarea>
        <textarea name="content3" id="editor3" rows="10" cols="80"></textarea>
        <button type="submit">Kirim</button>
    </form>

    <script>
        CKEDITOR.replace('editor1');
        CKEDITOR.replace('editor2');
        CKEDITOR.replace('editor3');
    </script>
</body>
</html>