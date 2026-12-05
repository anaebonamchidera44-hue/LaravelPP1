<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome to Our App</title>
</head>
<body>
    <div style="min-height: 100vh; width: 100%; display: flex; align-items: center; justify-content: center;">

        <div style="width: 40%; background-color: rgb(139, 136, 136); border-radius: 0.75rem; border: 1px solid #e2e8f0; shadow: 0 1px 3px rgba(0, 0, 0, 0.1); overflow: hidden; padding: 1rem;">

            <div style="padding: 1rem;">
                <p style="color: #505661; text-align:center;">You're All Set</p>
                <h1 style="font-size: 30px; text-align:center;">Welcome</h1>
            </div>

            <hr style="margin-top: 15px; margin-bottom: 35px;">

            <p>Hi there,</p>

            <br>

            <p>Thanks for signing up. We're happy to have you with us</p>

            <br>

            <p>Your account is ready whenever you are. Feel free to explore your dashboard and get things set up at your own pace.</p>
            <br><br>
            <span style="display:flex;"><hr style="width: 50%;">✦<hr style="width: 50%;"></span>
            <br>
            
            <a href="{{ route('pro') }}"  style="background-color: #2c69ccef; border-radius: 0.75rem; padding: 0.5rem 1rem; display: block; text-align: center; ">
                Get Started
            </a>
        </div>
    </div>
   
</body>
</html>


