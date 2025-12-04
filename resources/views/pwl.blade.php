<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Halaman Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">

    <style>
        
        body {
            display: flex;
            align-items: center; 
            justify-content: center; 
            min-height: 100vh;
            background-color: #f8f9fa; 
        }
        .login-box {
            width: 100%;
            max-width: 400px; 
            padding: 20px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
    </style>
</head>
<body>

    <div class="container text-center">
        <h2 class="mb-4" style="color: red; font-weight: bold;">Selamat Datang di Laravel 12</h2>

        <div class="card login-box mx-auto">
            <div class="card-body">
                <h4 class="card-title text-center mb-4">Login</h4>
                
                <form action="#" method="post"> 
                    <div class="mb-3 text-start">
                        <label for="username" class="form-label">Username:</label>
                        <input type="text" 
                               class="form-control" 
                               id="username" 
                               placeholder="Masukkan Username" 
                               required>
                    </div>

                    <div class="mb-4 text-start">
                        <label for="password" class="form-label">Password:</label>
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               placeholder="Masukkan Password" 
                               required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" 
                                class="btn btn-lg" 
                                style="background-color: #5cb85c; border-color: #5cb85c; color: white;">
                            Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- bootstrap  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous">
    </script>
</body>
</html>