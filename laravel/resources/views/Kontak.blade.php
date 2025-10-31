<body>
    @include('layouts.header')
    
        
    
    <div class="container mt-5 mb-5"></div>
    <h2>Form Kontak</h2>
    <form action="{{ route('kontak.kirim') }}" method="POST">
        @csrf
        <div class="mb-6">
            <label for="name" class="form-label">Nama:</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-6">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-6">
            <label for="no_hp" class="form-label">NO. HP:</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
        </div>
        <div class="mb-6">
            <label for="message" class="form-label">Pesan:</label>
            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
        </div>
    
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
</div>
   
    <h2 style="text-align: center"> ini adalah halaman kontak saya</h2>
    <p style="text-align: center"> ini adalah halaman yang berisi informasi mengenai kontak saya</p>

    
<div style="text-align: center">
    <h1>Kontak Saya</h1>
    <p>No. HP: 082137073159</p>
    <p>Email: alvankafa395@gmail.com</p>
    <p>Instagram: @alvanedison</p>
</div>
</body>
<hr>
@include('layouts.footer')