<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog App</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://jsdelivr.net" rel="stylesheet">
    
    <style>
        /* Ensures the CKEditor field has a clean height matching your form layout */
        .ck-editor__editable_inline {
            min-height: 200px;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Main Application Wrapper Layout Container -->
    <div class="container py-5">
        @yield('content')
    </div>

    <!-- Bootstrap 5.3 JS Bundle (Includes Popper) -->
    <script src="https://jsdelivr.net"></script>

    <!-- CKEditor 5 Classic Build -->
    <script src="https://jsdelivr.net"></script>
    <script src="https://jsdelivr.net"></script>

    <script>
        // Automatically boots up CKEditor on elements containing the .ckeditor target hook
        document.querySelectorAll('.ckeditor').forEach(element => {
            ClassicEditor
                .create(element)
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
</body>
</html>
