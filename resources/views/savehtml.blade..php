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
        'Name'          => $name,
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #2f386f;
      --cream: #f4eee2;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      background: var(--cream);
      font-family: "DM Sans", Arial, sans-serif;
      color: var(--navy);
    }

    header {
      background: var(--navy);
      border-radius: 0 0 24px 24px;
      padding: 46px 60px;
    }

    header h1 {
      color: #fff;
      font-size: 100px;
      font-weight: 700;
      line-height: 1.1;
    }

    .profile {
      display: flex;
      align-items: center;
      gap: 110px;
      padding: 56px 60px;
    }

    .photo {
      flex-shrink: 0;
      width: 570px;
      height: 766px;
      border: 10px solid var(--navy);
      border-radius: 50%;
      overflow: hidden;
    }

    .photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .info p {
      font-size: 64px;
      font-weight: 600;
      line-height: 1.55;
    }

    /* หน้าจอเล็ก: จัดรูปไว้ด้านบน ข้อมูลด้านล่าง */
    @media (max-width: 1200px) {
      header { padding: 24px 32px; }
      header h1 { font-size: 56px; }
      .profile {
        flex-direction: column;
        gap: 40px;
        padding: 40px 32px;
      }
      .photo { width: 300px; height: 400px; border-width: 6px; }
      .info p { font-size: 28px; }
    }
  </style>
</head>
<body>
  <header>
    <h1>My Profile</h1>
  </header>

  <main class="profile">
    <div class="photo">
      <img src="{{ asset($photo) }}" alt="{{ $name }}">
    </div>

    <div class="info">
      @foreach ($info as $label => $value)
        <p>{{ $label }} : {{ $value }}</p>
      @endforeach
    </div>
  </main>
</body>
</html>

