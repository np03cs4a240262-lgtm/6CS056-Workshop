<x-layouts.app title="Register">

    <div class="max-w-md mx-auto px-4 py-12">
        <div class="bg-white rounded-xl shadow-md p-8">

            <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">
                Create an Account
            </h1>

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <x-form-input
                    name="name"
                    label="Full Name"
                    :value="old('name')"
                    required
                />

                <x-form-input
                    name="email"
                    label="Email Address"
                    type="email"
                    :value="old('email')"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    required
                />

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition"
                >
                    Register
                </button>

            </form>

            <p class="text-center text-sm text-gray-600 mt-6">
                Already have an account?
                <a href="{{ url('/login') }}" class="text-blue-600 hover:underline">
                    Login here
                </a>
            </p>

        </div>
    </div>

</x-layouts.app>
