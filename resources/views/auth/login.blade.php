<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login GraPARI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ececec;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        .container-login {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card-login {
            width: 1050px;
            height: 650px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        /* LEFT PANEL */
        .left-panel {
            background: #E30613;
            color: white;
            height: 650px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
        }

        .left-panel h3 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .left-panel h1 {
            font-size: 75px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .left-panel p {
            font-size: 16px;
            font-weight: 400;
            opacity: 0.9;
        }

        .login-info {
            background: white;
            padding: 12px 35px;
            border-radius: 50px;
            margin-top: 30px;
            color: #E30613;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* RIGHT PANEL */
        .right-panel {
            height: 650px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative; /* Untuk memposisikan avatar secara absolute */
            padding: 40px;
        }

        .login-form {
            width: 100%;
            max-width: 380px;
            margin-top: -80px; /* Menaikkan form agar seimbang dengan posisi avatar di bawah */
        }

        .login-form h2 {
            margin-bottom: 30px;
            color: #000;
            font-size: 32px;
            font-weight: 700;
        }

        /* INPUT STYLING */
        .input-icon {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon .icon {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            z-index: 10;
            display: flex;
            align-items: center;
        }

        .custom-input {
            height: 55px;
            border-radius: 12px;
            padding-left: 55px;
            border: 2.5px solid #dcdcdc;
            font-size: 16px;
            color: #333;
            transition: all 0.3s ease;
        }

        .custom-input:focus {
            border-color: #E30613;
            box-shadow: none;
        }

        .custom-input::placeholder {
            color: #b5b5b5;
        }

        .btn-login {
            width: 100%;
            height: 52px;
            background: #E30613;
            color: white;
            font-size: 18px;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(227, 6, 19, 0.2);
        }

        .btn-login:hover {
            background: #c10010;
        }

        /* AVATAR & BUBBLE POSITIONING */
        .avatar-container {
            position: absolute;
            right: 20px;
            bottom: 0;
            display: flex;
            align-items: flex-end;
            z-index: 5;
        }

        .avatar-container img {
            width: 190px;
            height: auto;
            object-fit: contain;
        }

        .halo-bubble {
            border: 3px solid #E30613;
            color: #E30613;
            padding: 12px 30px;
            border-radius: 22px;
            font-size: 32px;
            font-weight: 800;
            background: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-right: -25px;
            margin-bottom: 120px; /* Mengatur ketinggian balon teks */
            position: relative;
        }
    </style>
</head>
<body>

<div class="container-login">
    <div class="card card-login">
        <div class="row g-0">
            
            <div class="col-md-5 left-panel">
                <h3>TELKOMSEL</h3>
                <h1>GraPARI</h1>
                <p>Sistem Monitoring Perangkat Pelanggan</p>
                <div class="login-info">
                    Silahkan login untuk melanjutkan
                </div>
            </div>

            <div class="col-md-7 right-panel">
                
                <div class="login-form">
                    <h2>Login</h2>

                    @if(session('error'))
                    <div class="alert alert-danger py-2 small">
                        {{ session('error') }}
                    </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf

                        <div class="input-icon">
                            <span class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 32 32" fill="none">
                                    <path d="M16 2C14.1435 2 12.363 2.7375 11.0503 4.05025C9.7375 5.36301 9 7.14348 9 9C9 10.8565 9.7375 12.637 11.0503 13.9497C12.363 15.2625 14.1435 16 16 16C17.8565 16 19.637 15.2625 20.9497 13.9497C22.2625 12.637 23 10.8565 23 9C23 7.14348 22.2625 5.36301 20.9497 4.05025C19.637 2.7375 17.8565 2 16 2ZM10 9C10 7.4087 10.6321 5.88258 11.7574 4.75736C12.8826 3.63214 14.4087 3 16 3C17.5913 3 19.1174 3.63214 20.2426 4.75736C21.3679 5.88258 22 7.4087 22 9C22 10.5913 21.3679 12.1174 20.2426 13.2426C19.1174 14.3679 17.5913 15 16 15C14.4087 15 12.8826 14.3679 11.7574 13.2426C10.6321 12.1174 10 10.5913 10 9ZM7.5 18C6.57174 18 5.6815 18.3687 5.02513 19.0251C4.36875 19.6815 4 20.5717 4 21.5V22.167C4 24.317 6.766 30 16 30C25.234 30 28 24.316 28 22.167V21.5C28 20.5717 27.6313 19.6815 26.9749 19.0251C26.3185 18.3687 25.4283 18 24.5 18H7.5ZM5 21.5C5 20.837 5.26339 20.2011 5.73223 19.7322C6.20107 19.2634 6.83696 19 7.5 19H24.5C25.163 19 25.7989 19.2634 26.2678 19.7322C26.7366 20.2011 27 20.837 27 21.5V22.167C27 23.684 24.765 29 16 29C7.235 29 5 23.684 5 22.167V21.5Z" fill="black" fill-opacity="0.3"/>
                                </svg>
                            </span>
                            <input type="text" name="username" class="form-control custom-input" placeholder="Username" required>
                        </div>

                        <div class="input-icon">
                            <span class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 32 32" fill="none">
                                    <path d="M22.6667 13.6667H22.3334V10.6667C22.3334 8.98696 21.6662 7.37605 20.4784 6.18832C19.2907 5.00059 17.6798 4.33333 16.0001 4.33333C14.3204 4.33333 12.7095 5.00059 11.5217 6.18832C10.334 7.37605 9.66675 8.98696 9.66675 10.6667V13.6667H9.33341C8.36095 13.6667 7.42832 14.053 6.74069 14.7406C6.05306 15.4282 5.66675 16.3609 5.66675 17.3333V24C5.66675 24.9725 6.05306 25.9051 6.74069 26.5927C7.42832 27.2804 8.36095 27.6667 9.33341 27.6667H22.6667C23.6392 27.6667 24.5718 27.2804 25.2595 26.5927C25.9471 25.9051 26.3334 24.9725 26.3334 24V17.3333C26.3334 16.3609 25.9471 15.4282 25.2595 14.7406C24.5718 14.053 23.6392 13.6667 22.6667 13.6667ZM11.6667 10.6667C11.6667 9.51739 12.1233 8.41519 12.936 7.60253C13.7486 6.78987 14.8508 6.33333 16.0001 6.33333C17.1494 6.33333 18.2516 6.78987 19.0642 7.60253C19.8769 8.41519 20.3334 9.51739 20.3334 10.6667V13.6667H11.6667V10.6667ZM24.3334 24C24.3334 24.442 24.1578 24.8659 23.8453 25.1785C23.5327 25.4911 23.1088 25.6667 22.6667 25.6667H9.33341C8.89139 25.6667 8.46746 25.4911 8.1549 25.1785C7.84234 24.8659 7.66675 24.442 7.66675 24V17.3333C7.66675 16.8913 7.84234 16.4674 8.1549 16.1548C8.46746 15.8423 8.89139 15.6667 9.33341 15.6667H22.6667C23.1088 15.6667 23.5327 15.8423 23.8453 16.1548C24.1578 16.4674 24.3334 16.8913 24.3334 17.3333V24Z" fill="black" fill-opacity="0.3"/>
                                </svg>
                            </span>
                            <input type="password" name="password" class="form-control custom-input" placeholder="Password" required>
                        </div>

                        <button class="btn-login" type="submit">Login</button>
                    </form>
                </div>

                <div class="avatar-container">
                    <div class="halo-bubble">Halo!</div>
                    <img src="{{ asset('images/Veronika.png') }}" alt="Veronika GraPARI">
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>