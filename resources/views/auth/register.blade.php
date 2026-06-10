<x-layouts.guest-layout title="TaskFlow - Register">
    
    <x-auth.logo title="TaskFlow" />
    <x-auth.card>


        <x-auth.header
            title="Create account"
            subtitle="Start managing your tasks efficiently"
        />

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-gutter">

            @csrf

            <!-- Name -->
            <x-forms.input
                name="name"
                label="Full Name"
                placeholder="John Doe"
            />

            <!-- Email -->
            <x-forms.input
                name="email"
                type="email"
                label="Email address"
                placeholder="name@example.com"
            />

            <!-- Password -->
            <x-forms.input
                name="password"
                type="password"
                label="Password"
                placeholder="••••••••"
            />

            <!-- Confirm Password -->
            <x-forms.input
                name="password_confirmation"
                type="password"
                label="Confirm Password"
                placeholder="••••••••"
            />

            <!-- Submit -->
            <x-buttons.primary type="submit">
                Create Account
            </x-buttons.primary>

        </form>

        <!-- Divider -->
        <x-auth.divider text="or continue with" />

        <!-- Social -->
        <x-auth.social />

    </x-auth.card>

    <!-- Footer link -->
    <x-auth.footer-link
        text="Already have an account?"
        link-text="Login here"
        href="{{ route('login') }}"
    />

</x-layouts.guest-layout>