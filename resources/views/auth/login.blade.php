<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')

</head>
<body>
    
    <div class="container m-auto sm:w-100 md:w-100">
        <form action="{{route('auth.login.post')}}" method="POST" class="gap-4 flex flex-col mt-20 justify-center">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Whoops!</strong>
                    <span class="block sm:inline">There were some problems with your input.</span>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @csrf
            <input type="text" name="email" value="{{old('email')}}" class="border p-2 w-full" placeholder="Type your email">
            <input type="password" name="password" value="{{old('password')}}" class="border p-2 w-full" placeholder="Type your password">
            <input type="submit" value="Login" class="border rounded hover:bg-blue-400 transition cursor-pointer p-2 w-full bg-blue-500 text-white">
            <a href="{{route("auth.register")}}" class="hover:text-blue-600 transition">You don't have an account? Click here to register</a>
        </form>
    </div>

</body>
</html>