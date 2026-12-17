<x-layouts.guest title="Daftar Akun Pelanggan">
    <div class="space-y-6">
        <div class="space-y-1">
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Registrasi Pelanggan</h1>
            <p class="text-sm text-slate-500">Gunakan nomor HP yang sudah terdaftar di pengelola FCA Net.</p>
        </div>

        <x-flash-messages />

        <form action="{{ route('register.process') }}" method="POST" class="space-y-4">
            @csrf

            <x-form.input
                name="nama"
                label="Nama Lengkap"
                type="text"
                :value="old('nama')"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
                maxlength="150"
                required
                autofocus
            />

            <x-form.input
                name="no_hp"
                label="Nomor HP (WhatsApp)"
                type="text"
                inputmode="tel"
                :value="old('no_hp')"
                placeholder="08xxxxxxxxxx"
                autocomplete="tel"
                hint="Nomor HP akan digunakan sebagai username untuk masuk."
                required
            />

            <x-form.input
                name="password"
                label="Password"
                type="password"
                placeholder="Minimal 6 karakter"
                autocomplete="new-password"
                minlength="6"
                required
            />

            <x-form.input
                name="password_confirmation"
                label="Konfirmasi Password"
                type="password"
                placeholder="Ulangi password"
                autocomplete="new-password"
                minlength="6"
                required
            />

            <x-button type="submit" class="w-full">
                Daftar Akun
            </x-button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-brand hover:text-brand-hover hover:underline underline-offset-4">
                Login di sini
            </a>
        </div>
    </div>
</x-layouts.guest>
