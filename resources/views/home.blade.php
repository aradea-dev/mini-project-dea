@extends('layouts.app')

@section('content')

<!-- HERO -->
<section style="padding:30px 20px; background:#0f172a; color:white; text-align:center;">
    <h1 style="font-size:40px; margin-bottom:10px;">Build Modern Websites</h1>
    <p style="margin-bottom:20px;">I create fast, responsive and SEO-friendly websites</p>

    <a href="/contact" style="background:#38bdf8; color:black; padding:10px 20px; text-decoration:none; border-radius:5px;">
        Contact Me
    </a>
</section>

<!-- ABOUT -->
<section style="padding:60px 20px; text-align:center;">
    <h2>About Me</h2>
    <p style="max-width:600px; margin:auto;">
        I am a web developer focusing on business websites and admin systems.
    </p>
</section>

<!-- SERVICES -->
<section style="padding:50px; background:#f1f5f9; color: black;">
    <h2 style="text-align:center;">Services</h2>

    <div style="display:flex; gap:20px; justify-content:center; margin-top:30px; flex-wrap:wrap;">

        <div style="background:white; padding:20px; width:250px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); transition:0.3s;"
     onmouseover="this.style.transform='translateY(-5px)'"
     onmouseout="this.style.transform='translateY(0)'">
            <h3>Company Website</h3>
            <p>Professional business website for your brand.</p>
        </div>

        <div style="background:white; padding:20px; width:250px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); transition:0.3s;"
     onmouseover="this.style.transform='translateY(-5px)'"
     onmouseout="this.style.transform='translateY(0)'">
            <h3>Landing Page</h3>
            <p>High-converting landing pages.</p>
        </div>

        <div style="background:white; padding:20px; width:250px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); transition:0.3s;"
     onmouseover="this.style.transform='translateY(-5px)'"
     onmouseout="this.style.transform='translateY(0)'">
            <h3>Admin Dashboard</h3>
            <p>Custom dashboard for managing your business.</p>
        </div>

    </div>
</section>

<!-- CONTACT -->
<section style="padding:60px 20px; text-align:center;">
    <h2>Contact Me</h2>
    <p>Let's build your project together</p>

    @if (session('success'))
        <div style="color:green;">
            {{ session('success') }}
        </div>
    @endif

    <form action="/contact" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Nama" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="message" placeholder="Pesan" required></textarea>

        <button type="submit">Kirim</button>
    </form>
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</section>

@endsection