<x-auth title="Login">
    <div>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <x-forms.error name="error" />

            <h3>Email</h3>
            <input 
                type="text" 
                name="email"
                required
            />
            
            <h3>Password</h3>
            <input 
                type="password" 
                name="password"
                required 
            />

            <button type="submit">Log in</button>
        </form>
    </div>
</x-auth>