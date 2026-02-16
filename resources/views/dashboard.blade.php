<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Success - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow-sm p-4 flex justify-between items-center">
        <span class="font-bold text-xl text-blue-600">My App</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:text-red-500 font-medium">
                Logout
            </button>
@csrf
    <button type="submit" class="text-red-500 hover:underline">
        Logout
    </button>
        </form>
    </nav>

    <main class="max-w-4xl mx-auto mt-10 p-6">
        <div class="bg-white rounded-lg shadow-md p-8 border-t-4 border-green-500">
            <h1 class="text-3xl font-bold text-gray-800">Login Successful! ?</h1>
            <p class="text-gray-600 mt-2">Welcome back, <span class="font-semibold text-blue-600">{{ Auth::user()->name }}</span>.</p>
            
            <div class="mt-6 p-4 bg-blue-50 rounded-md text-blue-700">
                This is your private dashboard. Only you can see this because you are authenticated.
            </div>
        </div>
    </main>

</body>
</html>