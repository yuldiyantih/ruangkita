<h2>Lupa Password?</h2>
<p>Masukkan email yang terdaftar untuk menerima link reset password.</p>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

@if($errors->any())
<p>{{ $errors->first() }}</p>
@endif

<form action="{{ route('password.email') }}" method="POST">
    @csrf

    <label>Email</label>
    <input type="email" name="email"
        placeholder="nama@email.com" required>

    <button type="submit">Kirim Link Reset</button>
</form>