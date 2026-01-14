# Module 5: Layout Admin

## Konsep Layout Admin

Layout Admin berfungsi sebagai **kerangka tampilan utama** untuk halaman admin, yang terdiri dari:

- Navbar
- Sidebar
- Area konten utama
- Footer

Setiap halaman admin hanya perlu **mengisi konten**, tanpa menulis ulang struktur HTML yang sama.

## Membuat Layout Admin

Buat file `admin.blade.php` pada path berikut:

```swift
resources/views/components/layouts/admin.blade.php
```

![image.png](attachment:d83f2c87-bea8-4b89-83df-067eb58e894a:image.png)

Isi dengan kode berikut:

```php
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="drawer lg:drawer-open w-full min-h-screen bg-gray-50">
        <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />
        <div class="drawer-content">
            <!-- Navbar -->
            <nav class="navbar w-full bg-base-300">
                <label for="my-drawer-4" aria-label="open sidebar" class="btn btn-square btn-ghost lg:hidden">
                    <!-- Sidebar toggle icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4">
                        <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path>
                        <path d="M9 4v16"></path>
                        <path d="M14 10l2 2l-2 2"></path>
                    </svg>
                </label>
            </nav>
            <!-- Page content -->
            {{ $slot }}
        </div>

        @include('components.admin.sidebar')
    </div>

    <footer class="bg-light text-center py-3">
        <div class="container">
            <p>© {{ date('Y') }} MyLaravelApp. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Section untuk script tambahan --}}
    @stack('scripts')
</body>

</html>
```

Pada bagian berikut, aplikasi menggunakan **Tailwind CSS** dan **DaisyUI** melalui CDN:

```php
<linkhref="https://cdn.jsdelivr.net/npm/daisyui@5"rel="stylesheet" />
<scriptsrc="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
```

- **Tailwind CSS** → Utility-first CSS framework untuk membangun UI secara cepat dan konsisten
- **DaisyUI** → Library komponen siap pakai (navbar, sidebar, button, card, alert, dll)

```php
<div>
	{{ --- Code Lainnya --- }}
	{{ $slot }}
</div>
```

`$slot` merupakan **Blade Component Slot**, yaitu area tempat konten halaman admin akan ditampilkan. Semua halaman yang menggunakan layout admin akan dirender di bagian ini.

```swift
<div>
	{{ --- Code Lainnya --- }}
	@include('components.admin.sidebar')
</div>
```

Kode di atas digunakan untuk **memanggil dan menampilkan komponen sidebar** ke dalam layout admin.

## Membuat Sidebar Admin

Buat file berikut:

```swift
resources/views/components/admin/sidebar.blade.php
```

Isi dengan kode berikut: