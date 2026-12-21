@php
    // ข้อมูลโปรไฟล์ แก้ไขได้ที่นี่ที่เดียว
    $name       = 'Kaysinee Lahdee';
    $nickname   = 'Plern';
    $birthDate  = '2006-06-12'; // ปี-เดือน-วัน
    $faculty    = 'Informatics, Software Engineering';
    $university = 'Burapha University';
    $photo      = 'images/profile.jpg'; // ไฟล์อยู่ที่ public/images/profile.jpg

    // คำนวณอายุจากวันเกิดอัตโนมัติ
    $age = \Carbon\Carbon::parse($birthDate)->age;

    $info = [
        'Nickname'      => $nickname,
        'Date of Birth' => \Carbon\Carbon::parse($birthDate)->format('d/m/Y'),
        'Age'           => $age,
        'Faculty'       => $faculty,
        'University'    => $university,
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile</title>
  @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
    @vite('resources/css/app.css')
  @else
    <style>{!! \Illuminate\Support\Str::after(file_get_contents(resource_path('css/app.css')), '/* Profile */') !!}</style>
  @endif
</head>
<body>
  <main class="profile">
    <header class="masthead">
      <h1><span aria-hidden="true">✳</span> My Profile</h1>
      <span class="school">{{ $university }}</span>
    </header>

    <div class="intro">
      <figure class="portrait">
        <div class="photo">
          <img src="{{ asset($photo) }}" alt="{{ $name }}">
        </div>
        <figcaption>{{ $nickname }} <span aria-hidden="true">♡</span></figcaption>
      </figure>

      <section class="info" aria-labelledby="name">
        <p class="greeting">Hello, I’m</p>
        <h2 id="name">{{ $name }}</h2>
        <dl>
          @foreach ($info as $label => $value)
            <div class="detail">
              <dt>{{ $label }}</dt>
              <dd>{{ $value }}</dd>
            </div>
          @endforeach
        </dl>
      </section>
    </div>
  </main>
</body>
</html>
