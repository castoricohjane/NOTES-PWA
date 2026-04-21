<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Name Page</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f5f8fb;
        }

        .card {
            background: #ffffff;
            padding: 50px 60px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            width: 520px;
        }

        h1 {
            margin: 0 0 20px 0;
            font-size: 36px;
        }

        h3 {
            margin: 10px 0;
            font-weight: normal;
            font-size: 22px;
            color: #555;
        }

        .back-btn {
            display: inline-block;
            margin-top: 40px;
            padding: 15px 45px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 20px;
            font-weight: 600;
        }

        .back-btn:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Hannah Jane P. Castorico</h1>
        <h3>Bachelor of Science in Information Technology</h3>
        <h3>3-G (Networking)</h3>

        <a href="{{ route('login') }}" class="back-btn">Back</a>
    </div>

</body>
</html>
