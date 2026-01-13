    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Document</title>
        @vite('resources/css/app.css')
    </head>
    <body class="bg-gray-100 flex justify-center items-center min-h-screen">
        <div class="bg-white w-full p-8 max-w-sm shadow-lg rounded-xl">
        <h1 class="text-2xl text-center text-gray-600 mb-1">Admin Login</h1>
        @error('user')
        <div class="text-red-500">{{ $message }}</div>
        @enderror
        <form action="/admin" method="post" class="space-y-4">
            @csrf
            <div class="form-group ">
                <label for="" class="mb-1 text-gray-600">
                    Admin name
                </label>
                <input type="text" placeholder="Enter Admin name" name="name" class="w-full border rounded-xl focus:outline-none border-gray-300 py-2 px-4">
                @error('name')
                <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="" class="mb-1 text-gray-600">
                    Password
                </label>
                <input type="password" placeholder="Enter Your Password" name="password" class="w-full border rounded-xl focus:outline-none border-gray-300 py-2 px-4">
                 @error('password')
                <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="w-full bg-blue-500 text-center text-white py-1 rounded-sm user-select-none cursor-pointer">Login</button>
        </form>
        </div>
    </body>
    </html>