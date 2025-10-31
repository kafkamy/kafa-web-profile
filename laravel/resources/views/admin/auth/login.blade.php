<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex; /* Untuk memposisikan card di tengah halaman */
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f4f4; /* Warna latar belakang halaman */
        }
        
        .login-card {
            background-color: #ffffff; /* Warna latar belakang card */
            padding: 20px 40px; /* Padding di dalam card */
            border-radius: 10px; /* Sudut membulat */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Bayangan untuk efek 3D */
            width: 300px; /* Lebar card */
            text-align: center;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left; /* Teks label sejajar kiri */
        }

        label {
            display: block; /* Membuat label berada di baris sendiri */
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; /* Memastikan padding tidak menambah lebar total */
        }

        button[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff; /* Warna tombol */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #0056b3; /* Warna tombol saat di-hover */
        }
    </style>
</head>
<body>

    @if ($errors->has('login_error'))
    <div class="alert alert-danger">
        {{ $errors->first('login_error') }}
    </div>
    @endif

    <div class="login-card"> 
        <h1>Admin Login</h1>
        
        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf 
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
     @if($errors->any())
          <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
            @endforeach
            </ul>
           </div>
    @endif

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>