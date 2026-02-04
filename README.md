# Laravel Simple File Manager

[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)
[![Laravel Version](https://img.shields.io/badge/Laravel-9.x-green)](https://laravel.com/docs/9.x)

A **lightweight and easy-to-use file manager package** for Laravel 9.  
Supports **image/file upload**, **live preview**, **Blade component**, and **CKEditor integration**.  

Perfect for projects where you need a modern file upload and selection interface, like Unisharp File Manager.

---

## ✨ Features

- Upload files and images to `storage/app/public/file-manager`  
- Full **Blade component** for inline usage: `@fileupload`  
- Modern **input + button inline layout**  
- Image preview thumbnail  
- Compatible with **multiple Blade inputs**  
- Easy **CKEditor integration**  
- Fully customizable CSS  

---

## 📦 Installation

1. **Clone the package inside your Laravel project** (or add via composer path):

```bash
composer require riwash/simple-file-manager

2) Register Service Provider (if not auto-discovered):

// config/app.php
'providers' => [
    // Other providers...
    Riwash\SimpleFileManager\SimpleFileManagerServiceProvider::class,
],


3) Publish assets and views:

php artisan vendor:publish --tag=public
php artisan vendor:publish --tag=views 


🛠 Usage
1. Blade Component

Use the @fileupload component in any Blade view:

@extends('layouts.app')

@section('content')

<h3>File Upload Example</h3>

{{-- Default --}}
@fileupload

{{-- Custom props --}}
@fileupload([
    'name' => 'profile_image',
    'placeholder' => 'Upload Profile Image',
    'previewWidth' => '150px'
])

@endsection


The component will render:

Input field

Inline "Select File" button

Image preview on the same line



3. CKEditor Integration

You can integrate with CKEditor for direct image insertion:

CKEDITOR.replace('editor', {
    height: 400,
    filebrowserBrowseUrl: "{{ route('file-manager.files') }}",
    filebrowserUploadUrl: "{{ route('file-manager.upload') }}?_token={{ csrf_token() }}",
    filebrowserUploadMethod: 'form'
});


Opens the file manager popup

Allows selecting/uploading images

Works with multiple CKEditor instances



4. File Storage

All uploaded files are stored in:

storage/app/public/file-manager


Accessible via URL: Storage::url($path)

You can publish assets for public access:

php artisan storage:link