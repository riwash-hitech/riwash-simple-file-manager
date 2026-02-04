
# Laravel Riwash Simple File Manager

[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)  
[![Laravel Version](https://img.shields.io/badge/Laravel-9.x-green)](https://laravel.com/docs/9.x)

**Laravel Simple File Manager** is a lightweight and easy-to-use file manager package for **Laravel 9 +**.  

It supports **image and file upload**, **live previews**, **Blade components**, and **CKEditor integration**, making it ideal for projects that require a modern file upload and selection interface, similar to Unisharp File Manager.

---

## ✨ Features

- Upload files and images to `storage/app/public/file-manager`  
- Full **Blade component** for inline usage: `@fileupload`  
- Modern **input + button inline layout**  
- Image preview thumbnails  
- Compatible with **multiple Blade inputs**  
- Easy **CKEditor integration**  
- Fully customizable CSS  

---

## 📦 Installation

1. **Install the package via Composer:**

```bash
composer require riwash/simple-file-manager
```

2. **Register the Service Provider** (if not auto-discovered):

```php
// config/app.php
'providers' => [
    // Other providers...
    Riwash\SimpleFileManager\SimpleFileManagerServiceProvider::class,
];
```

3. **Publish assets and views:**

```bash
php artisan vendor:publish --tag=public
php artisan vendor:publish --tag=views
```

---

## 🛠 Usage

### 1. Blade Component

You can use the `@fileupload` component in any Blade view:

```blade
@extends('layouts.app')

@section('content')

<h3>File Upload Example</h3>

{{-- Default --}}
<x-fileupload />

{{-- Custom props --}}
<x-fileupload 
    name="profile_image" 
    placeholder="Upload Profile Image" 
    previewWidth="150px" 
/>
@endsection


 let activeInputId = null;

    function openFileManager(inputId) {
        activeInputId = inputId;

        window.open(
            "{{ route('file-manager.files') }}?input=" + inputId,
            "FileManager",
            "width=900,height=600",
        );
    }
    
```

**The component renders:**

- Input field  
- Inline **Select File** button  
- Image preview on the same line  

---

### 2. CKEditor Integration

Integrate the file manager with CKEditor to allow direct image insertion:

```javascript
CKEDITOR.replace('editor', {
    height: 400,
    filebrowserBrowseUrl: "{{ route('file-manager.files') }}",
    filebrowserUploadUrl: "{{ route('file-manager.upload') }}?_token={{ csrf_token() }}",
    filebrowserUploadMethod: 'form'
});
```

**Features:**

- Opens the file manager popup  
- Allows selecting and uploading images  
- Supports multiple CKEditor instances  

---

### 3. File Storage

- All uploaded files are stored in:

```
storage/app/public/file-manager
```

- Accessible via URL:

```php
Storage::url($path)
```

- Make files publicly accessible:

```bash
php artisan storage:link
```
