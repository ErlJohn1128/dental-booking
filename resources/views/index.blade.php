<x-layout title="Booking">
    <div>
        <h1 class="text-2xl text-bold">Booking System</h1>
       <div class="flex flex-col">
            <a
                class="underline hover:text-blue-500 cursor-pointer"
            >
                Book an Appointment
            </a>
            <a href="{{ route('register') }}">
                Sign up
            </a>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Log out</button>
                </form>
            @endauth

            @guest
                <a
                href="{{ route('login')}}"
            >
                Login
            </a>
            @endguest

            
       </div>
    </div>
</x-layout>