<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #8f929a;
        }

        .auth-container {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 400px;
            background: #a9acb3;
            padding: 30px 25px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2328;
            font-size: 30px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #1f2328;
        }

        input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #b9bbc1;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(31,111,235,0.3);
        }

        .btn {
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            background: #1f6feb;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #1859bd;
        }

        .auth-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .auth-link a {
            text-decoration: none;
            font-weight: 600;
            color: #1f2328;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="auth-container">
        <div class="auth-card">

            <h2>Login</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>

                <button class="btn" type="submit">
                    Login
                </button>

            </form>

            <div class="auth-link">
                Don't have an account?
                <a href="{{ route('register') }}">Create an Account</a>
            </div>

        </div>
    </div>

</body>
</html>