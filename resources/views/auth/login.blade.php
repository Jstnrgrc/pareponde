<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Page</title>
  <style>
    /* Your existing CSS - unchanged */
    /* ... [same styles as before] ... */
  </style>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="login-container">
   
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-100 via-purple-100 to-blue-200">
      <div class="w-full max-w-md bg-white/90 rounded-2xl shadow-2xl p-10 backdrop-blur-lg border border-indigo-100">
        <div class="flex flex-col items-center mb-8">
          <img src="https://ui-avatars.com/api/?name=Login&background=6d28d9&color=fff&size=96" alt="Login" class="w-20 h-20 rounded-full shadow-md mb-4">
          <h2 class="text-4xl font-extrabold text-indigo-700 mb-2 tracking-tight">Welcome Back</h2>
          <p class="text-gray-500 text-center text-base">Sign in to your account</p>
        </div>


      @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded mb-4 text-center animate-pulse">
          {{ $errors->first() }}
        </div>
      @endif

      @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded mb-4 text-center animate-pulse">
          {{ session('success') }}
        </div>
      @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
          @csrf

          {{-- Email Field --}}
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
            <input type="email" id="email" name="email"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-gray-50 @error('email') border-red-500 @enderror transition duration-150"
                   placeholder="Email address"
                   value="{{ old('email') }}"
                   required autofocus>
          </div>

          {{-- Password Field --}}
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" id="password" name="password"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-gray-50 @error('password') border-red-500 @enderror transition duration-150"
                   placeholder="Password"
                   required>
          </div>

          {{-- Submit Button --}}
          <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 via-purple-500 to-blue-500 hover:from-indigo-600 hover:to-blue-600 text-white font-bold py-3 rounded-lg shadow-md transition duration-200">Login</button>

          <div class="flex justify-between mt-4 text-sm">
            <a href="#" class="text-indigo-500 hover:underline">Forgot Password?</a>
            <a href="#" class="text-indigo-500 hover:underline">Register</a>
          </div>
        </form>
      </div>
    </div>

      {{-- Email Field --}}
      <input type="email" id="email" name="email"
             class="@error('email') is-invalid @enderror"
             placeholder="Email address"
             value="{{ old('email') }}"
             required autofocus>

      {{-- Password Field --}}
      <input type="password" id="password" name="password"
             class="@error('password') is-invalid @enderror"
             placeholder="Password"
             required>

      {{-- Submit Button --}}
      <button type="submit">Login</button>

      <div class="links">
        <a href="#">Forgot Password?</a>
        <a href="#">Register</a>
      </div>
    </form>
  </div>
</body>
</html>
