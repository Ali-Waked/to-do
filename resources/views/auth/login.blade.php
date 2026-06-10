<x-layouts.guest-layout title="TaskFlow - Login">

    <x-auth.logo title="TaskFlow" />
    <x-auth.card>


        <x-auth.header
            title="Welcome back"
            subtitle="Enter your credentials to continue"
        />

        <form method="POST" action="{{ route('login') }}" class="space-y-gutter">

            @csrf

            <x-forms.input
                name="email"
                type="email"
                label="Email address"
                placeholder="name@example.com"
            />

            <x-forms.input
                name="password"
                type="password"
                label="Password"
                placeholder="••••••••"
            />

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between mt-sm">

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="accent-primary">
                    <span class="text-sm text-on-surface-variant">Remember me</span>
                </label>

                <a href="{{ route('password.request') }}"
                   class="text-sm text-primary hover:underline">
                    Forgot password?
                </a>

            </div>

            <x-buttons.primary type="submit">
                Log In
            </x-buttons.primary>

        </form>

        <x-auth.divider text="or continue with" />

        <x-auth.social />

    </x-auth.card>

    <x-auth.footer-link
        text="Don't have an account?"
        link-text="Register here"
        href="{{ route('register') }}"
    />

</x-layouts.guest-layout>