<x-auth title="Sign up">
    <div>
        <form method="POST" action="{{ route('register.store')}}">
            @csrf

            <x-forms.error name="error" />
            <h3>Name</h3>
            <input 
                name="name"
                type="text" 
                required 
            />

            <h3>Email</h3>
            <input 
                name="email"
                type="email" 
                required 
            />

            <h3>Confirm Email</h3>
            <input 
                name="confirm-email"
                type="email" 
                required 
            />

            <h3>Password</h3>
            <input 
                name="password"
                type="password" 
            />

            <button type="submit">Sign up</button>
        </form>
    </div>
</x-auth>