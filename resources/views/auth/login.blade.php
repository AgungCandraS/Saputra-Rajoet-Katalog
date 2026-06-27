<x-guest-layout>
    <div class="mx-auto max-w-5xl overflow-hidden rounded-[3rem] bg-card shadow-[0_30px_100px_rgba(40,30,25,0.05)] lg:grid lg:grid-cols-[1.1fr_0.9fr] border border-border">
        <!-- Left Side: Visual Branding -->
        <div class="relative hidden overflow-hidden bg-stone-900 lg:block">
            <img src="{{ asset('images/about-hero.jpg') }}" alt="Saputra Rajoet" class="absolute inset-0 h-full w-full object-cover opacity-30" />
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-stone-950/40 to-stone-950/80"></div>

            <div class="relative z-10 flex h-full flex-col justify-between p-12">
                <!-- Logo Section -->
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-card p-2 shadow-xl border border-white/5">
                        <img src="{{ asset('images/logo.png') }}" alt="SR" class="h-full w-full object-contain" />
                    </div>
                    <div>
                        <div class="font-display text-2xl tracking-wider text-primary-foreground">SAPUTRA RAJOET</div>
                        <div class="text-[9px] font-bold uppercase tracking-[0.4em] text-primary mt-1">Knitwear</div>
                    </div>
                </div>

                <!-- Hero Text -->
                <div>
                    <h1 class="font-display text-[5.5rem] font-medium uppercase leading-[0.85] tracking-tighter text-primary">
                        Timeless<br>Knitwear<br>Collection
                    </h1>
                    <div class="mt-10 h-[1px] w-16 bg-primary"></div>

                    <div class="mt-12 space-y-4 text-stone-400">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] leading-relaxed">Dedicated to craftsmanship and the art of knitting.</p>
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] leading-relaxed">Elevating everyday comfort with modern</p>
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] leading-relaxed text-primary">Indonesian elegance.</p>
                    </div>

                    <div class="mt-10 flex items-center gap-4">
                        <span class="text-[11px] font-bold uppercase tracking-[0.3em] text-stone-500">Since 2026</span>
                        <div class="h-[1px] w-48 bg-white/5"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="flex flex-col justify-center bg-card px-8 py-16 sm:px-12 lg:px-20">
            <div class="mx-auto w-full max-w-sm">
                <!-- Mobile Logo -->
                <div class="mb-12 text-center lg:hidden">
                    <div class="inline-flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-card p-1 shadow-md border border-border">
                            <img src="{{ asset('images/logo.png') }}" alt="SR" class="h-full w-full object-contain" />
                        </div>
                        <div class="text-left">
                            <div class="font-display text-xl tracking-wider text-foreground uppercase leading-none">Saputra Rajoet</div>
                            <div class="text-[8px] font-bold uppercase tracking-[0.4em] text-primary mt-1">Knitwear</div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="font-display text-6xl font-medium uppercase tracking-tight text-foreground leading-[0.9]">Sign In</h2>
                    <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground opacity-60">Admin Authentication</p>
                </div>

                <x-auth-session-status class="mt-8" :status="session('status')" />

                <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-12 space-y-8">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-3">
                        <label for="email" class="block text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground/60">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-6 pointer-events-none text-muted-foreground/30 transition-colors group-focus-within:text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   class="block w-full rounded-2xl border-border bg-background/50 py-5 pl-14 pr-6 text-sm tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5 placeholder:text-muted-foreground/20"
                                   placeholder="Your registered email" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground/60">Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-primary hover:opacity-70 transition-opacity" href="{{ route('password.request') }}">
                                    Forgot?
                                </a>
                            @endif
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-6 pointer-events-none text-muted-foreground/30 transition-colors group-focus-within:text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="block w-full rounded-2xl border-border bg-background/50 py-5 pl-14 pr-6 text-sm tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5 placeholder:text-muted-foreground/20"
                                   placeholder="Your account password" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center gap-3 cursor-pointer group">
                            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-border text-primary focus:ring-primary/10" name="remember">
                            <span class="text-[11px] font-extrabold uppercase tracking-[0.15em] text-muted-foreground group-hover:text-foreground transition-colors">Keep me signed in</span>
                        </label>
                    </div>

                    <button type="submit" class="relative flex w-full items-center justify-center gap-3 rounded-full bg-primary py-4 text-sm font-bold uppercase tracking-[0.25em] text-primary-foreground transition-all hover:bg-primary/90 active:scale-[0.98] shadow-lg shadow-primary/20">
                        Sign In
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
