<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Resume System')</title>
    <style>
        /* ===== Global Styles ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Floating cartoon clouds */
        body::before,
        body::after {
            content: '';
            position: fixed;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 100px;
            z-index: 0;
            animation: float 20s infinite ease-in-out;
        }

        body::before {
            width: 300px;
            height: 100px;
            top: 10%;
            left: -50px;
        }

        body::after {
            width: 400px;
            height: 120px;
            bottom: 20%;
            right: -100px;
            animation-delay: -10s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-20px) translateX(30px); }
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 40px;
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            border: 5px solid #4facfe;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .header h1 {
            font-size: 3rem;
            margin: 0;
            color: #4facfe;
            text-shadow: 4px 4px 0px #764ba2, 6px 6px 0px rgba(0,0,0,0.1);
            transform: rotate(-2deg);
            display: inline-block;
        }

        .header h3 {
            margin-top: 15px;
            font-weight: normal;
            color: #764ba2;
            font-size: 1.3rem;
        }

        .header p {
            margin: 8px 0;
            font-size: 1rem;
            color: #555;
        }

        /* Alert messages */
        .alert {
            padding: 15px 20px;
            border-radius: 20px;
            margin-bottom: 20px;
            font-weight: bold;
            animation: slideIn 0.5s ease;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 3px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 3px solid #dc3545;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 20px;
            border: 3px dashed #4facfe;
        }

        .section h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #764ba2;
            text-shadow: 2px 2px 0px #4facfe;
            display: inline-block;
            transform: rotate(-1deg);
        }

        /* Skills tags */
        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .skill-tag {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: bold;
            box-shadow: 4px 4px 0px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .skill-tag:hover {
            transform: translateY(-5px) rotate(5deg);
            box-shadow: 6px 6px 0px rgba(0,0,0,0.3);
        }

        /* Education & Experience items */
        .edu-item, .exp-item {
            background: white;
            border-left: 8px solid #4facfe;
            margin: 15px 0;
            padding: 15px 20px;
            border-radius: 15px;
            box-shadow: 4px 4px 0px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease;
        }

        .edu-item:hover, .exp-item:hover {
            transform: translateX(10px);
        }

        .edu-item h3, .exp-item h3 {
            margin: 0 0 8px 0;
            font-size: 1.3rem;
            color: #333;
        }

        .edu-item span, .exp-item span {
            font-size: 1rem;
            color: #666;
            font-weight: bold;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            margin: 10px 5px;
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 5px 5px 0px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-3px) rotate(-2deg);
            box-shadow: 7px 7px 0px rgba(0,0,0,0.3);
        }

        .btn:active {
            transform: translateY(0px);
            box-shadow: 3px 3px 0px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .btn-success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .button-group {
            text-align: center;
            margin-top: 30px;
        }

        /* Form styles */
        form {
            padding: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 8px;
            color: #764ba2;
            font-weight: bold;
            font-size: 1.1rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 15px;
            border: 3px solid #4facfe;
            font-size: 1rem;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            transition: all 0.3s ease;
            background: #f5f7fa;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #764ba2;
            box-shadow: 0 0 15px rgba(102, 126, 234, 0.4);
            transform: scale(1.02);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Login container */
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 40px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 5px solid #4facfe;
            text-align: center;
        }

        .login-container h2 {
            font-size: 2.5rem;
            color: #4facfe;
            text-shadow: 3px 3px 0px #764ba2;
            margin-bottom: 30px;
            transform: rotate(-2deg);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 20px auto;
            }

            .header h1 {
                font-size: 2rem;
            }

            .section h2 {
                font-size: 1.5rem;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    @yield('content')
</body>
</html>